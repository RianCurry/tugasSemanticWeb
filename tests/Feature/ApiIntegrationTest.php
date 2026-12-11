<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\Person;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([RoleSeeder::class, ReferenceDataSeeder::class]);
    }

    public function test_health_endpoints_are_consistent_across_aliases(): void
    {
        Http::fake([
            '*' => Http::response('', 200),
        ]);

        $canonical = $this->getJson('/api/v1/health')->assertOk();
        $apiAlias = $this->getJson('/api/health')->assertOk();
        $webAlias = $this->get('/health')->assertOk();

        foreach ([$canonical, $apiAlias, $webAlias] as $response) {
            $response
                ->assertJsonPath('status', 'ok')
                ->assertJsonPath('checks.database.status', 'ok')
                ->assertJsonPath('checks.fuseki.status', 'reachable');
        }
    }

    public function test_api_auth_alias_issues_and_accepts_a_token(): void
    {
        $user = $this->userWithRole(RoleName::Operator, ['email' => 'api-alias@pao.test']);

        $login = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'integration',
        ])->assertOk();

        $token = $login->json('data.token');
        $this->assertNotEmpty($token);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.roles.0', RoleName::Operator->value);

        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_search_alias_matches_the_versioned_contract(): void
    {
        Sanctum::actingAs($this->userWithRole(RoleName::Operator));

        $person = $this->person('Budi Santoso', '1990-05-17');

        $payload = [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ];

        foreach (['/api/v1/search/citizens', '/api/search/citizens'] as $endpoint) {
            $this->postJson($endpoint, $payload)
                ->assertOk()
                ->assertJsonPath('success', true)
                ->assertJsonPath('data.match_status', 'exact_match')
                ->assertJsonPath('data.candidates.0.person_reference', $person->person_reference);
        }
    }

    public function test_search_alias_requires_authentication_and_returns_json(): void
    {
        $this->postJson('/api/search/citizens', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ])
            ->assertUnauthorized()
            ->assertJsonStructure(['message']);
    }

    public function test_search_results_are_paginated_and_page_size_is_bounded(): void
    {
        Sanctum::actingAs($this->userWithRole(RoleName::Operator));

        foreach (range(1, 3) as $index) {
            $this->person('Budi Santoso', '1990-05-17');
        }

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
            'per_page' => 999,
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('per_page');

        $first = $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
            'per_page' => 2,
        ])->assertOk();

        $first->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.current_page', 1)
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('data.match_status', 'ambiguous_match')
            ->assertJsonCount(2, 'data.candidates');

        $second = $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
            'per_page' => 2,
            'page' => 2,
        ])->assertOk();

        $second->assertJsonPath('meta.per_page', 2)
            ->assertJsonPath('meta.current_page', 2)
            ->assertJsonPath('meta.last_page', 2)
            ->assertJsonCount(1, 'data.candidates');
    }

    public function test_unknown_api_routes_return_json_errors(): void
    {
        $this->getJson('/api/v1/does-not-exist')
            ->assertNotFound()
            ->assertJsonStructure(['message']);

        $this->deleteJson('/api/v1/health')
            ->assertStatus(405);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function userWithRole(RoleName $role, array $attributes = []): User
    {
        $roleModel = Role::query()->where('name', $role->value)->firstOrFail();

        $user = User::factory()->create($attributes);
        $user->roles()->attach($roleModel);

        return $user;
    }

    private function person(string $name, string $birthDate): Person
    {
        return Person::factory()->create([
            'full_name' => $name,
            'birth_date' => $birthDate,
        ]);
    }
}
