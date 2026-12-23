<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TestingAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TestingAdminSeederTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'PaoSemantic#Test2026!';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    public function test_seeder_creates_one_active_admin_with_hashed_password(): void
    {
        $this->seed(TestingAdminSeeder::class);

        $user = User::query()->where('email', TestingAdminSeeder::EMAIL)->firstOrFail();

        $this->assertSame(TestingAdminSeeder::NAME, $user->name);
        $this->assertTrue($user->isActiveAccount());
        $this->assertTrue($user->hasRole(RoleName::Admin));
        $this->assertNotSame(self::PASSWORD, $user->password);
        $this->assertTrue(Hash::check(self::PASSWORD, $user->password));
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(TestingAdminSeeder::class);
        $this->seed(TestingAdminSeeder::class);

        $this->assertSame(1, User::query()->where('email', TestingAdminSeeder::EMAIL)->count());
    }

    public function test_seeded_admin_can_login_and_open_dashboard(): void
    {
        $this->seed(TestingAdminSeeder::class);

        $this->post('/login', [
            'email' => TestingAdminSeeder::EMAIL,
            'password' => self::PASSWORD,
        ])->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertOk();
    }

    public function test_seeded_admin_can_login_through_api(): void
    {
        $this->seed(TestingAdminSeeder::class);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => TestingAdminSeeder::EMAIL,
            'password' => self::PASSWORD,
            'device_name' => 'seeder-test',
        ])->assertOk();

        $this->assertNotEmpty($response->json('data.token'));
        $this->assertSame(RoleName::Admin->value, $response->json('data.user.roles.0'));
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->seed(TestingAdminSeeder::class);

        $this->postJson('/api/v1/auth/login', [
            'email' => TestingAdminSeeder::EMAIL,
            'password' => 'wrong-password',
        ])->assertStatus(422);
    }

    public function test_seeder_refuses_to_run_outside_local_and_testing(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        try {
            (new TestingAdminSeeder)->run();
        } finally {
            $this->app->detectEnvironment(fn (): string => 'testing');
        }

        $this->assertSame(0, User::query()->where('email', TestingAdminSeeder::EMAIL)->count());
    }
}
