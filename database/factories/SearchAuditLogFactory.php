<?php

namespace Database\Factories;

use App\Models\SearchAuditLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SearchAuditLog>
 */
class SearchAuditLogFactory extends Factory
{
    protected $model = SearchAuditLog::class;

    public function definition(): array
    {
        return [
            'user_id' => null,
            'search_type' => fake()->randomElement(['EXACT', 'SEMANTIC', 'HYBRID']),
            'search_result' => fake()->randomElement(['EXACT', 'STRONG', 'AMBIGUOUS', 'NO_MATCH']),
            'criteria_count' => fake()->numberBetween(2, 5),
            'criteria_fingerprint' => hash('sha256', fake()->uuid()),
            'searched_at' => now(),
        ];
    }
}
