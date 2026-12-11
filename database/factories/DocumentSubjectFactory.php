<?php

namespace Database\Factories;

use App\Models\Document;
use App\Models\DocumentSubject;
use App\Models\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DocumentSubject>
 */
class DocumentSubjectFactory extends Factory
{
    protected $model = DocumentSubject::class;

    public function definition(): array
    {
        return [
            'document_id' => Document::factory(),
            'person_id' => Person::factory(),
            'subject_role' => fake()->randomElement(['SUBJECT', 'OWNER', 'WITNESS']),
        ];
    }
}
