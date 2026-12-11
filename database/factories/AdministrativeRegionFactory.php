<?php

namespace Database\Factories;

use App\Models\AdministrativeRegion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdministrativeRegion>
 */
class AdministrativeRegionFactory extends Factory
{
    protected $model = AdministrativeRegion::class;

    public function definition(): array
    {
        return [
            'parent_region_id' => null,
            'region_code' => fake()->unique()->numerify('##########'),
            'region_name' => fake()->city(),
            'region_type' => fake()->randomElement(['PROVINCE', 'CITY', 'DISTRICT', 'VILLAGE']),
        ];
    }
}
