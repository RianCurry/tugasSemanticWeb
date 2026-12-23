<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\Person;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\ReferenceDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSearchAndRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, ReferenceDataSeeder::class]);
    }

    public function test_guest_can_search_without_login_and_results_hide_sensitive_data(): void
    {
        $person = Person::factory()->create([
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ]);

        $response = $this->post('/search', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ]);

        $response->assertOk()
            ->assertSee('Hasil pencarian')
            ->assertDontSee($person->person_reference)
            ->assertDontSee('Detail penduduk');
    }

    public function test_public_search_rejects_identity_number_field(): void
    {
        $this->post('/search', [
            'full_name' => 'Budi Santoso',
            'identity_number' => '1234567890',
        ])->assertSessionHasErrors('identity_number');
    }

    public function test_guest_cannot_access_dashboard_or_admin(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin/users')->assertRedirect('/login');
        $this->get('/admin/persons')->assertRedirect('/login');
    }

    public function test_non_admin_user_cannot_access_admin_routes(): void
    {
        $user = $this->userWithRole(RoleName::User);

        $this->actingAs($user)->get('/admin/users')->assertForbidden();
        $this->actingAs($user)->get('/admin/persons')->assertForbidden();
        $this->actingAs($user)->get('/admin/audit-logs')->assertForbidden();
    }

    public function test_admin_can_access_admin_routes(): void
    {
        $admin = $this->userWithRole(RoleName::Admin);

        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/persons')->assertOk();
    }

    public function test_public_search_handles_fuseki_unavailable(): void
    {
        config(['pao.fuseki.base_url' => 'http://127.0.0.1:39999']);
        Person::factory()->create(['full_name' => 'Budi Santoso', 'birth_date' => '1990-05-17']);

        $this->post('/search', [
            'full_name' => 'Budi Santoso',
            'birth_date' => '1990-05-17',
        ])->assertOk()->assertSee('Hasil pencarian');
    }

    public function test_bootstrap_admin_command_creates_user_without_default_credentials(): void
    {
        $this->artisan('pao:bootstrap-admin', [
            '--name' => 'Admin',
            '--email' => 'super@example.test',
            '--password' => 'VeryStrongPassword123!',
        ])->assertExitCode(0);

        $user = User::query()->where('email', 'super@example.test')->firstOrFail();
        $this->assertTrue($user->hasRole(RoleName::Admin));
        $this->assertSame('active', $user->account_status);
    }

    private function userWithRole(RoleName $role, array $attributes = []): User
    {
        $roleModel = Role::query()->where('name', $role->value)->firstOrFail();
        $user = User::factory()->create(array_merge(['account_status' => 'active'], $attributes));
        $user->roles()->attach($roleModel);

        return $user;
    }
}
