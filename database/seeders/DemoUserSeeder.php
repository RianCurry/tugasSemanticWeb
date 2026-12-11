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
            ['name' => 'Administrator Demo', 'email' => 'admin@pao.test', 'role' => RoleName::Administrator],
            ['name' => 'Operator Demo', 'email' => 'operator@pao.test', 'role' => RoleName::Operator],
            ['name' => 'Data Manager Demo', 'email' => 'data@pao.test', 'role' => RoleName::DataManager],
            ['name' => 'Researcher Demo', 'email' => 'researcher@pao.test', 'role' => RoleName::Researcher],
        ];

        foreach ($accounts as $account) {
            $role = Role::query()->where('name', $account['role']->value)->firstOrFail();

            $user = User::query()->updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($password),
                    'email_verified_at' => now(),
                ],
            );

            $user->roles()->syncWithoutDetaching([$role->id]);
        }
    }
}
