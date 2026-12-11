<?php

namespace Database\Factories;

use App\Models\DataSource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DataSource>
 */
class DataSourceFactory extends Factory
{
    protected $model = DataSource::class;

    public function definition(): array
    {
        return [
            'source_name' => fake()->company().' Registry',
            'source_type' => 'SYNTHETIC',
            'source_version' => fake()->numerify('v#.#.#'),
            'last_sync_at' => fake()->dateTimeBetween('-1 month'),
        ];
    }
}
