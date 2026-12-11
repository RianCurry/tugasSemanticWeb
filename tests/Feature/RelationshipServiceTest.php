<?php

namespace Tests\Feature;

use App\Enums\RelationshipType;
use App\Exceptions\DomainRuleException;
use App\Models\Person;
use App\Models\PersonRelationship;
use App\Services\Citizen\RelationshipService;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelationshipServiceTest extends TestCase
{
    use RefreshDatabase;

    private RelationshipService $relationships;

    protected function setUp(): void
    {
        parent::setUp();

        $this->relationships = app(RelationshipService::class);
    }

    public function test_person_cannot_relate_to_themselves(): void
    {
        $person = Person::factory()->create();

        $this->expectException(DomainRuleException::class);

        $this->relationships->relate($person, $person, RelationshipType::Mother);
    }

    public function test_it_records_mother_and_father_relationships(): void
    {
        $child = Person::factory()->create();
        $mother = Person::factory()->create();
        $father = Person::factory()->create();

        $this->relationships->assignParent($child, $mother, RelationshipType::Mother);
        $this->relationships->assignParent($child, $father, RelationshipType::Father);

        $active = $this->relationships->parents($child);

        $this->assertCount(2, $active);
        $this->assertEqualsCanonicalizing(
            ['MOTHER', 'FATHER'],
            $active->pluck('relationship_type')->all(),
        );
    }

    public function test_duplicate_active_mother_is_rejected(): void
    {
        $child = Person::factory()->create();
        $mother = Person::factory()->create();
        $other = Person::factory()->create();

        $this->relationships->assignParent($child, $mother, RelationshipType::Mother);

        $this->expectException(DomainRuleException::class);

        $this->relationships->relate($child, $other, RelationshipType::Mother);
    }

    public function test_assigning_new_mother_closes_previous_relationship(): void
    {
        $child = Person::factory()->create();
        $first = Person::factory()->create();
        $second = Person::factory()->create();

        $this->travelTo('2020-01-01');
        $old = $this->relationships->assignParent($child, $first, RelationshipType::Mother);

        $this->travelTo('2024-01-01');
        $new = $this->relationships->assignParent($child, $second, RelationshipType::Mother);

        $old->refresh();

        $this->assertSame('2023-12-31', $old->valid_until->toDateString());
        $this->assertNull($new->valid_until);

        $current = $this->relationships->activeRelationship($child, RelationshipType::Mother);
        $this->assertSame($second->id, $current->related_person_id);

        $historical = $this->relationships->activeRelationship($child, RelationshipType::Mother, '2021-06-01');
        $this->assertSame($first->id, $historical->related_person_id);
    }

    public function test_relationship_can_be_ended(): void
    {
        $child = Person::factory()->create();
        $mother = Person::factory()->create();

        $relationship = $this->relationships->assignParent($child, $mother, RelationshipType::Mother, '2025-01-01');

        $this->relationships->end($relationship, '2025-06-30');

        $this->assertSame('2025-06-30', $relationship->valid_until->toDateString());
        $this->assertNull($this->relationships->activeRelationship($child, RelationshipType::Mother, '2025-07-01'));
    }

    public function test_database_rejects_self_relationship_even_without_service(): void
    {
        $person = Person::factory()->create();

        $this->expectException(QueryException::class);

        PersonRelationship::create([
            'person_id' => $person->id,
            'related_person_id' => $person->id,
            'relationship_type' => RelationshipType::Child->value,
        ]);
    }

    public function test_invalid_valid_range_is_rejected(): void
    {
        $person = Person::factory()->create();
        $relative = Person::factory()->create();

        $this->expectException(DomainRuleException::class);

        $this->relationships->relate(
            $person,
            $relative,
            RelationshipType::Spouse,
            '2020-01-01',
            '2019-01-01',
        );
    }
}
