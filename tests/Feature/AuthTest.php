<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    public function test_login_screen_is_available_to_guests(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk');
    }

    public function test_valid_web_credentials_authenticate_the_user(): void
    {
        $user = User::factory()->create(['email' => 'operator@pao.test']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_web_credentials_are_rejected(): void
    {
        $user = User::factory()->create(['email' => 'operator@pao.test']);

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout_from_web(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_dashboard_requires_authentication(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_api_login_returns_token_and_roles(): void
    {
        $user = $this->userWithRole(RoleName::Operator, ['email' => 'operator@pao.test']);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'phpunit',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.email', $user->email)
            ->assertJsonPath('data.user.roles.0', RoleName::Operator->value)
            ->assertJsonStructure([
                'data' => [
                    'token',
                    'token_type',
                    'expires_in_minutes',
                    'user' => ['id', 'name', 'email', 'roles'],
                ],
            ]);

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'phpunit',
        ]);
    }

    public function test_api_login_rejects_invalid_credentials(): void
    {
        $this->postJson('/api/v1/auth/login', [
            'email' => 'nobody@pao.test',
            'password' => 'wrong-password',
        ])->assertStatus(422)->assertJsonValidationErrors('email');
    }

    public function test_api_me_requires_authentication(): void
    {
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();
    }

    public function test_api_me_returns_the_authenticated_user(): void
    {
        $user = $this->userWithRole(RoleName::Researcher, ['email' => 'researcher@pao.test']);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email)
            ->assertJsonPath('data.roles.0', RoleName::Researcher->value);
    }

    public function test_api_logout_revokes_the_current_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('phpunit');

        $this->withHeader('Authorization', 'Bearer '.$token->plainTextToken)
            ->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_admin_endpoint_requires_authentication(): void
    {
        $this->getJson('/api/v1/admin/users')->assertUnauthorized();
    }

    public function test_non_admin_is_forbidden_from_admin_endpoint(): void
    {
        $user = $this->userWithRole(RoleName::Operator);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/admin/users')->assertForbidden();
    }

    public function test_administrator_can_list_users(): void
    {
        $admin = $this->userWithRole(RoleName::Administrator, ['email' => 'admin@pao.test']);
        User::factory()->create(['email' => 'other@pao.test']);

        Sanctum::actingAs($admin);

        $this->getJson('/api/v1/admin/users')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'name', 'email', 'roles'],
                ],
            ]);
    }

    public function test_login_is_rate_limited(): void
    {
        config([
            'pao.auth.login_max_attempts' => 2,
            'pao.auth.login_decay_seconds' => 60,
        ]);

        $payload = ['email' => 'rate-limited@pao.test', 'password' => 'wrong-password'];

        $this->postJson('/api/v1/auth/login', $payload)->assertStatus(422);
        $this->postJson('/api/v1/auth/login', $payload)->assertStatus(422);
        $this->postJson('/api/v1/auth/login', $payload)->assertStatus(429);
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
}
