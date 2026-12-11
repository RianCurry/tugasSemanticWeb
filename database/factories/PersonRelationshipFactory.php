<?php

namespace Database\Factories;

use App\Enums\RelationshipType;
use App\Models\Person;
use App\Models\PersonRelationship;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PersonRelationship>
 */
class PersonRelationshipFactory extends Factory
{
    protected $model = PersonRelationship::class;

    public function definition(): array
    {
        return [
            'person_id' => Person::factory(),
            'related_person_id' => Person::factory(),
            'relationship_type' => fake()->randomElement(RelationshipType::cases())->value,
            'valid_from' => null,
            'valid_until' => null,
        ];
    }
}
