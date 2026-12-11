<?php

namespace Database\Factories;

use App\Models\AdministrativeRegion;
use App\Models\GovernmentInstitution;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GovernmentInstitution>
 */
class GovernmentInstitutionFactory extends Factory
{
    protected $model = GovernmentInstitution::class;

    public function definition(): array
    {
        return [
            'institution_code' => fake()->unique()->bothify('INST-####'),
            'institution_name' => fake()->company(),
            'region_id' => AdministrativeRegion::factory(),
        ];
    }
}
