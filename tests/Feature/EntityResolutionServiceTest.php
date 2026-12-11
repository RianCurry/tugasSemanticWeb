<?php

namespace Tests\Feature;

use App\Enums\MatchStatus;
use App\Enums\RelationshipType;
use App\Models\Identity;
use App\Models\Person;
use App\Services\Citizen\RelationshipService;
use App\Services\Search\EntityResolutionService;
use App\Services\Search\SearchNormalizer;
use App\Services\Security\PiiProtector;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EntityResolutionServiceTest extends TestCase
{
    use RefreshDatabase;

    private EntityResolutionService $resolver;

    private SearchNormalizer $normalizer;

    private PiiProtector $protector;

    protected function setUp(): void
    {
        parent::setUp();

        $this->resolver = app(EntityResolutionService::class);
        $this->normalizer = app(SearchNormalizer::class);
        $this->protector = app(PiiProtector::class);
    }

    public function test_all_attributes_matching_exactly_yields_exact(): void
    {
        $person = $this->person('Budi Santoso', '1990-05-17');

        $result = $this->resolve([
            'full_name' => 'Budi Santoso',
            'birth_date' => '17/05/1990',
        ]);

        $this->assertSame(MatchStatus::Exact, $result['status']);
        $this->assertCount(1, $result['candidates']);
        $this->assertTrue($person->is($result['candidates'][0]['person']));
    }

    public function test_partial_name_match_yields_strong(): void
    {
        $this->person('Budi Santoso', '1990-05-17');

        $result = $this->resolve([
            'full_name' => 'Budi',
            'birth_date' => '1990-05-17',
        ]);

        $this->assertSame(MatchStatus::Strong, $result['status']);
        $this->assertCount(1, $result['candidates']);
        $this->assertFalse($result['candidates'][0]['all_exact']);
    }

    public function test_conflicting_attribute_excludes_candidate(): void
    {
        $this->person('Budi Santoso', '1990-05-17');

        $result = $this->resolve([
            'full_name' => 'Budi Santoso',
            'birth_date' => '1991-01-01',
        ]);

        $this->assertSame(MatchStatus::NoMatch, $result['status']);
        $this->assertSame([], $result['candidates']);
    }

    public function test_multiple_qualifying_candidates_are_ambiguous(): void
    {
        $this->person('Budi Santoso', '1990-05-17');
        $this->person('Budi Santoso', '1990-05-17');

        $result = $this->resolve([
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ]);

        $this->assertSame(MatchStatus::Ambiguous, $result['status']);
        $this->assertCount(2, $result['candidates']);
    }

    public function test_mother_name_is_matched_through_relationship(): void
    {
        $mother = $this->person('Siti Aminah', '1965-02-02');
        $child = $this->person('Andi Pratama', '2002-04-15', mother: $mother);

        $result = $this->resolve([
            'full_name' => 'Andi Pratama',
            'mother_name' => 'Siti Aminah',
        ]);

        $this->assertSame(MatchStatus::Exact, $result['status']);
        $this->assertTrue($child->is($result['candidates'][0]['person']));
    }

    public function test_identity_number_is_matched_by_fingerprint(): void
    {
        $person = $this->person('Andi Pratama', '2002-04-15', nik: '3273010101010001');

        $result = $this->resolve([
            'birth_date' => '2002-04-15',
            'identity_number' => '3273 0101 0101 0001',
        ]);

        $this->assertSame(MatchStatus::Exact, $result['status']);
        $this->assertTrue($person->is($result['candidates'][0]['person']));
    }

    private function person(string $name, string $birthDate, ?string $nik = null, ?Person $mother = null): Person
    {
        $person = Person::factory()->create([
            'full_name' => $name,
            'birth_date' => $birthDate,
        ]);

        if ($nik !== null) {
            Identity::factory()->create([
                'person_id' => $person->id,
                'identity_number_encrypted' => $this->protector->encrypt($nik),
                'identity_number_hash' => $this->protector->fingerprint($nik),
            ]);
        }

        if ($mother !== null) {
            app(RelationshipService::class)->relate(
                $person,
                $mother,
                RelationshipType::Mother,
                now()->subYears(20),
            );
        }

        return $person;
    }

    /**
     * @param  array<string, string>  $input
     * @return array{status: MatchStatus, candidates: list<array<string, mixed>>}
     */
    private function resolve(array $input): array
    {
        return $this->resolver->resolve($this->normalizer->normalize($input));
    }
}
