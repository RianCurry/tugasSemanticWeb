<?php

namespace Tests\Feature;

use App\Models\AdministrativeRegion;
use App\Models\DataSource;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\Family;
use App\Models\GovernmentInstitution;
use App\Models\Person;
use App\Services\Security\PiiProtector;
use App\Services\Semantic\OntologyService;
use App\Services\Semantic\RdfGraphBuilder;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RdfGraphBuilderTest extends TestCase
{
    use RefreshDatabase;

    public function test_graph_is_pseudonymous_and_contains_semantic_relations(): void
    {
        $this->seed(ReferenceDataSeeder::class);

        $protector = app(PiiProtector::class);
        $ontology = app(OntologyService::class);

        $source = DataSource::query()->where('source_name', 'DUKCAPIL_SIMULASI')->firstOrFail();
        $region = AdministrativeRegion::query()->where('region_type', 'VILLAGE')->firstOrFail();
        $institution = GovernmentInstitution::query()->firstOrFail();
        $ktp = DocumentType::query()->where('code', 'KTP_EL')->firstOrFail();
        $valid = DocumentStatus::query()->where('code', 'VALID')->firstOrFail();

        $mother = Person::factory()->create([
            'full_name' => 'Rahasia Ibu',
            'birth_date' => '1960-01-01',
        ]);

        $child = Person::factory()->create([
            'full_name' => 'Rahasia Anak',
            'birth_date' => '2000-02-02',
        ]);

        $child->relationships()->create([
            'related_person_id' => $mother->id,
            'relationship_type' => 'MOTHER',
            'valid_from' => now()->subYears(20)->toDateString(),
        ]);

        $child->identities()->create([
            'identity_type' => 'NIK',
            'identity_number_encrypted' => $protector->encrypt('3273010101019999'),
            'identity_number_hash' => $protector->fingerprint('3273010101019999'),
        ]);

        $family = Family::factory()->create();

        $child->familyMemberships()->create([
            'family_id' => $family->id,
            'membership_role' => 'CHILD',
            'valid_from' => now()->subYears(5)->toDateString(),
        ]);

        $document = Document::factory()->create([
            'document_type_id' => $ktp->id,
            'family_id' => $family->id,
            'issued_by_id' => $institution->id,
            'issued_region_id' => $region->id,
            'data_source_id' => $source->id,
        ]);

        $document->subjects()->create([
            'person_id' => $child->id,
            'subject_role' => 'OWNER',
        ]);

        $document->statusHistory()->create([
            'status_id' => $valid->id,
            'data_source_id' => $source->id,
            'valid_from' => now(),
            'recorded_at' => now(),
        ]);

        $graph = app(RdfGraphBuilder::class)->build();

        $this->assertStringContainsString($ontology->personUri($child->person_reference), $graph);
        $this->assertStringContainsString($ontology->personUri($mother->person_reference), $graph);
        $this->assertStringContainsString($document->document_reference, $graph);
        $this->assertStringContainsString('ElectronicIdentityCard', $graph);
        $this->assertStringContainsString('ActiveStatus', $graph);
        $this->assertStringContainsString('hasDocument', $graph);
        $this->assertStringContainsString('hasMother', $graph);
        $this->assertStringContainsString('DUKCAPIL_SIMULASI', $graph);

        $this->assertStringNotContainsString('Rahasia Anak', $graph);
        $this->assertStringNotContainsString('Rahasia Ibu', $graph);
        $this->assertStringNotContainsString('2000-02-02', $graph);
        $this->assertStringNotContainsString('1960-01-01', $graph);
        $this->assertStringNotContainsString('3273010101019999', $graph);
        $this->assertStringNotContainsString('fullName', $graph);
        $this->assertStringNotContainsString('birthDate', $graph);
    }
}
