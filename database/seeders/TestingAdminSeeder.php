<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class TestingAdminSeeder extends Seeder
{
    public const EMAIL = 'admin@pao.test';

    public const NAME = 'admin';

    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('TestingAdminSeeder dilewati: hanya untuk local/testing.');

            return;
        }

        $role = Role::query()->where('name', RoleName::Admin->value)->first();

        if ($role === null) {
            throw new RuntimeException('Role admin tidak ditemukan. Jalankan RoleSeeder terlebih dahulu.');
        }

        $password = (string) env('PAO_TEST_ADMIN_PASSWORD', 'PaoSemantic#Test2026!');

        $user = User::query()->updateOrCreate(
            ['email' => self::EMAIL],
            [
                'name' => self::NAME,
                'password' => Hash::make($password),
                'account_status' => 'active',
                'email_verified_at' => now(),
            ],
        );

        $user->roles()->syncWithoutDetaching([$role->id]);
    }
}
