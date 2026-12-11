<?php

namespace Database\Factories;

use App\Models\DataSource;
use App\Models\Document;
use App\Models\DocumentType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition(): array
    {
        $issue = fake()->dateTimeBetween('-5 years', 'now');

        return [
            'document_reference' => (string) Str::uuid(),
            'document_type_id' => DocumentType::factory(),
            'family_id' => null,
            'issued_by_id' => null,
            'issued_region_id' => null,
            'data_source_id' => DataSource::factory(),
            'document_number_encrypted' => null,
            'document_number_hash' => null,
            'issue_date' => $issue,
            'expiry_date' => fake()->optional()->dateTimeBetween($issue),
            'last_updated' => now(),
        ];
    }
}
