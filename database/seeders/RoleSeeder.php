<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [RoleName::Administrator, 'Administrator sistem'],
            [RoleName::Operator, 'Petugas layanan administrasi'],
            [RoleName::DataManager, 'Pengelola sumber data dan sinkronisasi'],
            [RoleName::Researcher, 'Peneliti dataset sintetis dan ontologi'],
        ];

        foreach ($roles as [$role, $description]) {
            Role::updateOrCreate(
                ['name' => $role->value],
                ['description' => $description],
            );
        }
    }
}
