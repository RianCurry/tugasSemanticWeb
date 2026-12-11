<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\Person;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SearchPerformanceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Target from SDD 13.5 / PRD: search p95 must stay at or below 3 seconds on
     * the synthetic test dataset.
     */
    private const P95_BUDGET_MS = 3000.0;

    private const DATASET_SIZE = 300;

    private const SAMPLES = 20;

    public function test_search_p95_stays_within_the_three_second_budget(): void
    {
        $this->seed(RoleSeeder::class);
        config(['pao.search.rate_per_minute' => 1000]);

        $operator = $this->userWithRole(RoleName::Operator);
        Sanctum::actingAs($operator);

        Person::factory()->count(self::DATASET_SIZE)->create();

        $target = Person::factory()->create([
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ]);

        $payload = [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ];

        $this->postJson('/api/v1/search/citizens', $payload)
            ->assertOk()
            ->assertJsonPath('data.match_status', 'exact_match')
            ->assertJsonPath('data.candidates.0.person_reference', $target->person_reference);

        $durations = [];

        for ($sample = 0; $sample < self::SAMPLES; $sample++) {
            $startedAt = microtime(true);

            $this->postJson('/api/v1/search/citizens', $payload)
                ->assertOk()
                ->assertJsonPath('meta.total', 1);

            $durations[] = (microtime(true) - $startedAt) * 1000;
        }

        sort($durations);

        $p95Index = max((int) ceil(0.95 * self::SAMPLES) - 1, 0);
        $p95 = $durations[$p95Index];

        $this->assertLessThan(
            self::P95_BUDGET_MS,
            $p95,
            sprintf(
                'p95 pencarian %.1f ms melampaui anggaran %.0f ms (dataset %d warga).',
                $p95,
                self::P95_BUDGET_MS,
                self::DATASET_SIZE,
            ),
        );
    }

    private function userWithRole(RoleName $role): User
    {
        $roleModel = Role::query()->where('name', $role->value)->firstOrFail();

        $user = User::factory()->create();
        $user->roles()->attach($roleModel);

        return $user;
    }
}
