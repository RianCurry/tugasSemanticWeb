<?php

namespace Database\Factories;

use App\Models\DocumentType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DocumentType>
 */
class DocumentTypeFactory extends Factory
{
    protected $model = DocumentType::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('DOC-####'),
            'name' => fake()->randomElement(['Akta Kelahiran', 'Kartu Keluarga', 'KTP', 'Akta Perkawinan']),
            'category' => fake()->randomElement(['CIVIL_REGISTRATION', 'IDENTITY', 'FAMILY']),
            'description' => fake()->sentence(),
        ];
    }
}
