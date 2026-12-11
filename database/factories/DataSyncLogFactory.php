<?php

namespace Database\Factories;

use App\Models\DataSource;
use App\Models\DataSyncLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DataSyncLog>
 */
class DataSyncLogFactory extends Factory
{
    protected $model = DataSyncLog::class;

    public function definition(): array
    {
        return [
            'data_source_id' => DataSource::factory(),
            'sync_status' => fake()->randomElement(['SUCCESS', 'PARTIAL', 'FAILED']),
            'records_processed' => fake()->numberBetween(0, 1000),
            'records_failed' => fake()->numberBetween(0, 50),
            'started_at' => fake()->dateTimeBetween('-1 month'),
            'finished_at' => fake()->dateTimeBetween('-1 month'),
        ];
    }
}
