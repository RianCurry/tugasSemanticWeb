<?php

namespace Database\Factories;

use App\Models\DocumentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DocumentStatus>
 */
class DocumentStatusFactory extends Factory
{
    protected $model = DocumentStatus::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('STATUS-####'),
            'name' => fake()->randomElement(['Valid', 'Expired', 'Pending', 'Revoked']),
            'description' => fake()->sentence(),
        ];
    }
}
