<?php

namespace Tests\Feature;

use App\Enums\MatchStatus;
use App\Enums\MembershipRole;
use App\Enums\RelationshipType;
use App\Models\Document;
use App\Models\DocumentStatusHistory;
use App\Models\DocumentSubject;
use App\Models\Family;
use App\Models\FamilyMembership;
use App\Models\Identity;
use App\Models\Person;
use App\Models\PersonRelationship;
use App\Models\SemanticResourceMapping;
use App\Services\Search\SearchService;
use App\Services\Security\PiiProtector;
use Carbon\CarbonImmutable;
use Database\Seeders\DummyPopulationSeeder;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\SyntheticDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DummyPopulationSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_exactly_100_marked_dummy_persons_idempotently(): void
    {
        $this->seed(DummyPopulationSeeder::class);

        $this->assertSame(100, Person::query()->count());
        $this->assertSame(100, $this->dummyPersons()->count());
        $this->assertSame(25, Family::query()->count());
        $this->assertSame(25, $this->dummyFamilies()->count());

        $identities = Identity::query()
            ->where('identity_type', DummyPopulationSeeder::IDENTITY_TYPE)
            ->get();

        $this->assertCount(100, $identities);
        $this->assertSame(100, $identities->pluck('identity_number_hash')->unique()->count());

        $protector = app(PiiProtector::class);

        foreach ($identities as $identity) {
            $number = $protector->decrypt($identity->identity_number_encrypted);

            $this->assertMatchesRegularExpression('/^9999\d{12}$/', $number);
            $this->assertSame($protector->fingerprint($number), $identity->identity_number_hash);
        }

        $documentCount = Document::query()->count();
        $historyCount = DocumentStatusHistory::query()->count();
        $documentSubjectCount = Document::query()->withCount('subjects')->get()->sum('subjects_count');

        $this->assertGreaterThan(0, $documentCount);

        $this->seed(DummyPopulationSeeder::class);

        $this->assertSame(100, Person::query()->count());
        $this->assertSame(100, $this->dummyPersons()->count());
        $this->assertSame(25, Family::query()->count());
        $this->assertSame(100, Identity::query()->count());
        $this->assertSame($documentCount, Document::query()->count());
        $this->assertSame($historyCount, DocumentStatusHistory::query()->count());
        $this->assertSame(
            $documentSubjectCount,
            Document::query()->withCount('subjects')->get()->sum('subjects_count'),
        );
    }

    public function test_family_memberships_and_relationships_are_consistent(): void
    {
        $this->seed(DummyPopulationSeeder::class);

        $memberships = FamilyMembership::query()->active()->get();

        $this->assertCount(100, $memberships);
        $this->assertSame(100, $memberships->pluck('person_id')->unique()->count());
        $this->assertSame(25, $memberships->where('membership_role', MembershipRole::Head->value)->count());
        $this->assertSame(25, $memberships->where('membership_role', MembershipRole::Spouse->value)->count());
        $this->assertSame(50, $memberships->where('membership_role', MembershipRole::Child->value)->count());
        $this->assertSame(
            25,
            FamilyMembership::query()->active()->where('membership_role', MembershipRole::Head->value)
                ->distinct()->count('family_id'),
        );

        $this->assertSame(
            0,
            PersonRelationship::query()->whereColumn('person_id', 'related_person_id')->count(),
        );

        $spouseCount = PersonRelationship::query()
            ->where('relationship_type', RelationshipType::Spouse->value)
            ->count();
        $this->assertSame(25, $spouseCount);

        $children = Person::query()
            ->whereHas('relationships', fn ($query) => $query->ofType(RelationshipType::Mother)->active())
            ->with(['familyMemberships', 'relationships'])
            ->get();

        $this->assertCount(50, $children);

        foreach ($children as $child) {
            $mother = $child->activeMotherRelationship?->relatedPerson;
            $father = $child->activeFatherRelationship?->relatedPerson;

            $this->assertNotNull($mother);
            $this->assertNotNull($father);
            $this->assertNotSame($child->id, $mother->id);
            $this->assertNotSame($child->id, $father->id);

            $familyId = $child->familyMemberships->firstWhere('valid_until', null)?->family_id;

            $this->assertNotNull($familyId);
            $this->assertDatabaseHas('family_memberships', [
                'family_id' => $familyId,
                'person_id' => $mother->id,
            ]);
            $this->assertDatabaseHas('family_memberships', [
                'family_id' => $familyId,
                'person_id' => $father->id,
            ]);

            $this->assertTrue(
                CarbonImmutable::parse($mother->birth_date)->lessThan(CarbonImmutable::parse($child->birth_date)),
            );
            $this->assertTrue(
                CarbonImmutable::parse($father->birth_date)->lessThan(CarbonImmutable::parse($child->birth_date)),
            );
        }
    }

    public function test_documents_and_statuses_cover_complete_and_incomplete_scenarios(): void
    {
        $this->seed(DummyPopulationSeeder::class);

        $documentTypes = Document::query()
            ->with('type')
            ->get()
            ->pluck('type.code')
            ->unique()
            ->sort()
            ->values()
            ->all();

        $this->assertSame(
            ['AKTA_KELAHIRAN', 'AKTA_PERKAWINAN', 'KARTU_KELUARGA', 'KTP_EL'],
            $documentTypes,
        );

        $statuses = DocumentStatusHistory::query()
            ->with('status')
            ->get()
            ->pluck('status.code')
            ->unique()
            ->sort()
            ->values()
            ->all();

        $this->assertSame(['EXPIRED', 'PENDING', 'REVOKED', 'VALID'], $statuses);

        $documentCounts = Person::query()
            ->withCount('documentSubjects')
            ->get()
            ->pluck('document_subjects_count');

        $this->assertTrue($documentCounts->contains(0), 'Harus ada penduduk tanpa dokumen.');
        $this->assertTrue($documentCounts->max() >= 3, 'Harus ada penduduk dengan beberapa dokumen.');

        $ktpKode = 'KTP_EL';
        $eligibleAdultsWithoutKtp = Person::query()
            ->whereDate('birth_date', '<=', CarbonImmutable::parse(DummyPopulationSeeder::KTP_ELIGIBILITY_REFERENCE_DATE)->subYears(17)->toDateString())
            ->whereDoesntHave('documentSubjects.document.type', function ($query) use ($ktpKode): void {
                $query->where('code', $ktpKode);
            })
            ->count();

        $this->assertGreaterThan(0, $eligibleAdultsWithoutKtp, 'Harus ada penduduk dewasa tanpa KTP.');

        $childrenWithoutBirthCertificate = Person::query()
            ->whereDate('birth_date', '>', CarbonImmutable::parse(DummyPopulationSeeder::KTP_ELIGIBILITY_REFERENCE_DATE)->subYears(17)->toDateString())
            ->whereDoesntHave('documentSubjects.document.type', function ($query): void {
                $query->where('code', 'AKTA_KELAHIRAN');
            })
            ->count();

        $this->assertGreaterThan(0, $childrenWithoutBirthCertificate, 'Harus ada anak tanpa akta kelahiran.');

        $familiesWithoutFamilyCard = Family::query()
            ->whereDoesntHave('documents.type', function ($query): void {
                $query->where('code', 'KARTU_KELUARGA');
            })
            ->count();

        $this->assertGreaterThan(0, $familiesWithoutFamilyCard);

        $protector = app(PiiProtector::class);
        $document = Document::query()->firstOrFail();

        $this->assertStringStartsWith(
            DummyPopulationSeeder::DOCUMENT_NUMBER_PREFIX,
            $protector->decrypt($document->document_number_encrypted),
        );
        $this->assertSame(
            $protector->fingerprint($protector->decrypt($document->document_number_encrypted)),
            $document->document_number_hash,
        );
    }

    public function test_search_scenarios_work_with_dummy_data(): void
    {
        $this->seed(DummyPopulationSeeder::class);

        $search = app(SearchService::class);

        $exact = $search->search([
            'full_name' => 'Budi Santoso',
            'birth_date' => '1975-03-12',
        ], null, 15, 1);

        $this->assertSame(MatchStatus::Exact, $exact['status']);
        $this->assertSame(1, $exact['total']);
        $this->assertSame('Budi Santoso', $exact['candidates'][0]['full_name']);
        $this->assertGreaterThanOrEqual(3, count($exact['candidates'][0]['documents']));

        $partial = $search->search([
            'full_name' => 'Budi',
            'birth_date' => '1975-03-12',
        ], null, 15, 1);

        $this->assertSame(MatchStatus::Strong, $partial['status']);
        $this->assertSame(1, $partial['total']);

        $similar = $search->search([
            'full_name' => 'Andi Pratama',
            'birth_date' => '1973-12-24',
        ], null, 15, 1);

        $this->assertSame(MatchStatus::Strong, $similar['status']);
        $this->assertSame('Andi Pratama Saputra', $similar['candidates'][0]['full_name']);

        $caseVariant = $search->search([
            'full_name' => 'Budi Santoso',
            'birth_date' => '1982-02-17',
        ], null, 15, 1);

        $this->assertSame(MatchStatus::Exact, $caseVariant['status']);
        $this->assertSame('BUDI SANTOSO', $caseVariant['candidates'][0]['full_name']);

        $ambiguous = $search->search([
            'full_name' => 'Siti Aminah',
            'birth_date' => '1978-06-20',
        ], null, 15, 1);

        $this->assertSame(MatchStatus::Ambiguous, $ambiguous['status']);
        $this->assertSame(2, $ambiguous['total']);

        $byMother = $search->search([
            'full_name' => 'Andi Pratama',
            'mother_name' => 'Siti Aminah',
        ], null, 15, 1);

        $this->assertSame(MatchStatus::Exact, $byMother['status']);
        $this->assertSame(1, $byMother['total']);
        $this->assertSame('Andi Pratama', $byMother['candidates'][0]['full_name']);

        $byIdentity = $search->search([
            'birth_date' => '1975-03-12',
            'identity_number' => '9999 0000 0000 0001',
        ], null, 15, 1);

        $this->assertSame(MatchStatus::Exact, $byIdentity['status']);
        $this->assertSame(1, $byIdentity['total']);
        $this->assertStringStartsWith(
            DummyPopulationSeeder::PERSON_REFERENCE_PREFIX,
            (string) $byIdentity['candidates'][0]['person_reference'],
        );

        $withoutDocuments = $search->search([
            'full_name' => 'Wayan Sudarma',
            'birth_date' => '1970-12-12',
        ], null, 15, 1);

        $this->assertSame(MatchStatus::Exact, $withoutDocuments['status']);
        $this->assertSame([], $withoutDocuments['candidates'][0]['documents']);
    }

    public function test_dummy_residents_have_consistent_region_hierarchy(): void
    {
        $this->seed(DummyPopulationSeeder::class);

        $persons = $this->dummyPersons()->with('birthRegion.parent.parent.parent')->get();

        $this->assertCount(100, $persons);

        foreach ($persons as $person) {
            $village = $person->birthRegion;

            $this->assertNotNull($village);
            $this->assertSame('VILLAGE', $village->region_type);
            $this->assertSame('DISTRICT', $village->parent?->region_type);
            $this->assertSame('CITY', $village->parent?->parent?->region_type);
            $this->assertSame('PROVINCE', $village->parent?->parent?->parent?->region_type);
        }

        $regionCounts = $persons->pluck('birth_region_id')->unique()->count();
        $this->assertGreaterThanOrEqual(10, $regionCounts);
    }

    public function test_purge_command_only_removes_marked_dummy_data(): void
    {
        $this->seed(ReferenceDataSeeder::class);
        $this->seed(SyntheticDataSeeder::class);

        $baselinePerson = Person::query()->firstOrFail();
        SemanticResourceMapping::query()->create([
            'person_id' => $baselinePerson->id,
            'resource_uri' => 'http://example.org/pao#baseline-person',
            'resource_type' => 'person',
        ]);

        $counts = fn (): array => [
            Person::query()->count(),
            Family::query()->count(),
            Identity::query()->count(),
            Document::query()->count(),
            DocumentStatusHistory::query()->count(),
            DocumentSubject::query()->count(),
            FamilyMembership::query()->count(),
            PersonRelationship::query()->count(),
        ];

        $baselineCounts = $counts();

        $this->seed(DummyPopulationSeeder::class);

        $dummyPerson = $this->dummyPersons()->firstOrFail();
        $dummyMapping = SemanticResourceMapping::query()->create([
            'person_id' => $dummyPerson->id,
            'resource_uri' => 'http://example.org/pao#dummy-person',
            'resource_type' => 'person',
        ]);

        $this->artisan('pao:purge-dummy-population', ['--force' => true])
            ->assertSuccessful();

        $this->assertSame(0, $this->dummyPersons()->count());
        $this->assertSame(0, $this->dummyFamilies()->count());
        $this->assertSame(0, Document::query()->whereRaw(
            'document_reference::text LIKE ?',
            [DummyPopulationSeeder::DOCUMENT_REFERENCE_PREFIX.'%'],
        )->count());
        $this->assertDatabaseMissing('semantic_resource_mappings', ['id' => $dummyMapping->id]);
        $this->assertDatabaseHas('semantic_resource_mappings', [
            'person_id' => $baselinePerson->id,
            'resource_uri' => 'http://example.org/pao#baseline-person',
        ]);
        $this->assertSame($baselineCounts, $counts());
        $this->assertGreaterThan(0, $counts()[0]);
    }

    private function dummyPersons()
    {
        return Person::query()->whereRaw(
            'person_reference::text LIKE ?',
            [DummyPopulationSeeder::PERSON_REFERENCE_PREFIX.'%'],
        );
    }

    private function dummyFamilies()
    {
        return Family::query()->whereRaw(
            'family_reference::text LIKE ?',
            [DummyPopulationSeeder::FAMILY_REFERENCE_PREFIX.'%'],
        );
    }
}
