<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\Identity;
use App\Models\Person;
use App\Models\Role;
use App\Models\SearchAuditLog;
use App\Models\User;
use App\Services\Security\PiiProtector;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CitizenSearchTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private PiiProtector $protector;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);

        $this->user = $this->userWithRole(RoleName::User);
        $this->protector = app(PiiProtector::class);
    }

    public function test_single_attribute_search_is_rejected(): void
    {
        Sanctum::actingAs($this->user);

        $this->postJson('/api/v1/search/citizens', ['full_name' => 'Budi Santoso'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('criteria');

        $this->assertDatabaseCount('search_audit_logs', 0);
    }

    public function test_two_attribute_search_returns_exact_match(): void
    {
        Sanctum::actingAs($this->user);

        $person = $this->person('Budi Santoso', '1990-05-17');

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '17/05/1990',
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.match_status', 'exact_match')
            ->assertJsonPath('data.criteria_count', 2)
            ->assertJsonPath('data.candidates.0.person_reference', $person->person_reference)
            ->assertJsonPath('meta.total', 1);

        $log = SearchAuditLog::query()->sole();

        $this->assertSame($this->user->id, $log->user_id);
        $this->assertSame('ATTRIBUTE', $log->search_type);
        $this->assertSame('EXACT', $log->search_result);
        $this->assertSame(2, $log->criteria_count);
    }

    public function test_partial_name_returns_strong_match(): void
    {
        Sanctum::actingAs($this->user);

        $this->person('Budi Santoso', '1990-05-17');

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Budi',
            'birth_date' => '1990-05-17',
        ])
            ->assertOk()
            ->assertJsonPath('data.match_status', 'strong_match');
    }

    public function test_unknown_citizen_returns_no_match(): void
    {
        Sanctum::actingAs($this->user);

        $this->person('Budi Santoso', '1990-05-17');

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Tidak Ada',
            'birth_date' => '1990-05-17',
        ])
            ->assertOk()
            ->assertJsonPath('data.match_status', 'no_match')
            ->assertJsonPath('data.candidates', [])
            ->assertJsonPath('meta.total', 0);

        $this->assertSame('NO_MATCH', SearchAuditLog::query()->sole()->search_result);
    }

    public function test_multiple_candidates_return_ambiguous_match(): void
    {
        Sanctum::actingAs($this->user);

        $this->person('Budi Santoso', '1990-05-17');
        $this->person('Budi Santoso', '1990-05-17');

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ])
            ->assertOk()
            ->assertJsonPath('data.match_status', 'ambiguous_match')
            ->assertJsonPath('meta.total', 2);

        $this->assertSame('AMBIGUOUS', SearchAuditLog::query()->sole()->search_result);
    }

    public function test_search_can_match_mother_name(): void
    {
        Sanctum::actingAs($this->user);

        $mother = $this->person('Siti Aminah', '1965-02-02');
        $child = $this->person('Andi Pratama', '2002-04-15', mother: $mother);

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Andi Pratama',
            'mother_name' => 'Siti Aminah',
        ])
            ->assertOk()
            ->assertJsonPath('data.match_status', 'exact_match')
            ->assertJsonPath('data.candidates.0.person_reference', $child->person_reference);
    }

    public function test_admin_can_search_by_identity_number(): void
    {
        $admin = $this->userWithRole(RoleName::Admin);
        Sanctum::actingAs($admin);

        $person = $this->person('Andi Pratama', '2002-04-15', nik: '3273010101010001');

        $this->postJson('/api/v1/search/citizens', [
            'birth_date' => '2002-04-15',
            'identity_number' => '3273 0101 0101 0001',
        ])
            ->assertOk()
            ->assertJsonPath('data.match_status', 'exact_match')
            ->assertJsonPath('data.candidates.0.person_reference', $person->person_reference);
    }

    public function test_non_admin_cannot_search_by_identity_number(): void
    {
        Sanctum::actingAs($this->user);

        $this->postJson('/api/v1/search/citizens', [
            'birth_date' => '2002-04-15',
            'identity_number' => '3273 0101 0101 0001',
        ])->assertStatus(422)->assertJsonValidationErrors('identity_number');
    }

    public function test_audit_log_does_not_store_raw_identity_values(): void
    {
        Sanctum::actingAs($this->user);

        $this->person('Budi Santoso', '1990-05-17');

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ])->assertOk();

        $log = SearchAuditLog::query()->sole();
        $attributes = json_encode($log->getAttributes());

        $this->assertStringNotContainsString('budi', mb_strtolower((string) $attributes));
        $this->assertStringNotContainsString('1990-05-17', (string) $attributes);

        $expected = $this->protector->fingerprint(
            json_encode(
                ['birth_date' => '1990-05-17', 'full_name' => 'budi santoso'],
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
            ),
        );

        $this->assertSame($expected, $log->criteria_fingerprint);
    }

    public function test_inactive_user_cannot_search(): void
    {
        $inactive = $this->userWithRole(RoleName::User);
        $inactive->forceFill(['account_status' => 'suspended'])->save();
        Sanctum::actingAs($inactive);

        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ])->assertForbidden();
    }

    public function test_search_requires_authentication(): void
    {
        $this->postJson('/api/v1/search/citizens', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ])->assertUnauthorized();
    }

    public function test_search_is_rate_limited_per_user(): void
    {
        config(['pao.search.rate_per_minute' => 2]);

        Sanctum::actingAs($this->user);

        $payload = [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ];

        $this->postJson('/api/v1/search/citizens', $payload)->assertOk();
        $this->postJson('/api/v1/search/citizens', $payload)->assertOk();
        $this->postJson('/api/v1/search/citizens', $payload)->assertStatus(429);
    }

    private function person(string $name, string $birthDate, ?string $nik = null, ?Person $mother = null): Person
    {
        $person = Person::factory()->create([
            'full_name' => $name,
            'birth_date' => $birthDate,
        ]);

        if ($nik !== null) {
            Identity::factory()->create([
                'person_id' => $person->id,
                'identity_number_encrypted' => $this->protector->encrypt($nik),
                'identity_number_hash' => $this->protector->fingerprint($nik),
            ]);
        }

        if ($mother !== null) {
            $person->relationships()->create([
                'related_person_id' => $mother->id,
                'relationship_type' => 'MOTHER',
                'valid_from' => now()->subYears(20)->toDateString(),
            ]);
        }

        return $person;
    }

    private function userWithRole(RoleName $role): User
    {
        $roleModel = Role::query()->where('name', $role->value)->firstOrFail();

        $user = User::factory()->create();
        $user->roles()->attach($roleModel);

        return $user;
    }
}
