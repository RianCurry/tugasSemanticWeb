<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Local/testing demo accounts. Never run in production environments.
 */
class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('DemoUserSeeder dilewati: hanya untuk local/testing.');

            return;
        }

        $password = (string) env('PAO_DEMO_PASSWORD', 'password');

        $accounts = [
            [
                'name' => 'Admin Demo',
                'email' => 'admin@pao.test',
                'role' => RoleName::Admin,
                'institution' => 'Disdukcapil Kota Bandung',
                'organizational_unit' => 'Sekretariat',
                'position' => 'Administrator Sistem',
            ],
            [
                'name' => 'User Demo',
                'email' => 'user@pao.test',
                'role' => RoleName::User,
                'institution' => null,
                'organizational_unit' => null,
                'position' => null,
            ],
        ];

        foreach ($accounts as $account) {
            $role = Role::query()->where('name', $account['role']->value)->firstOrFail();

            $user = User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($password),
                    'account_status' => 'active',
                    'email_verified_at' => now(),
                    'institution' => $account['institution'] ?? null,
                    'organizational_unit' => $account['organizational_unit'] ?? null,
                    'position' => $account['position'] ?? null,
                ],
            );

            $user->roles()->sync([$role->id]);
        }
    }
}
