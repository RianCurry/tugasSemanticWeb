<?php

namespace Database\Factories;

use App\Models\Person;
use App\Models\SemanticResourceMapping;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SemanticResourceMapping>
 */
class SemanticResourceMappingFactory extends Factory
{
    protected $model = SemanticResourceMapping::class;

    public function definition(): array
    {
        return [
            'person_id' => Person::factory(),
            'document_id' => null,
            'family_id' => null,
            'resource_uri' => 'http://example.org/pao#person/'.Str::uuid(),
            'resource_type' => 'PERSON',
        ];
    }
}
