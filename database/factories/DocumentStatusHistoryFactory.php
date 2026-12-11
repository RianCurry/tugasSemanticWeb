<?php

namespace Database\Factories;

use App\Models\DataSource;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentStatusHistory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DocumentStatusHistory>
 */
class DocumentStatusHistoryFactory extends Factory
{
    protected $model = DocumentStatusHistory::class;

    public function definition(): array
    {
        return [
            'document_id' => Document::factory(),
            'status_id' => DocumentStatus::factory(),
            'data_source_id' => DataSource::factory(),
            'valid_from' => now(),
            'valid_until' => null,
            'recorded_at' => now(),
            'status_note' => fake()->optional()->sentence(),
        ];
    }
}
