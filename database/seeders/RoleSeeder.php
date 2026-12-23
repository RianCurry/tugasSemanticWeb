<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [RoleName::User, 'Pengguna terdaftar'],
            [RoleName::Admin, 'Administrator sistem'],
        ];

        foreach ($roles as [$role, $description]) {
            Role::updateOrCreate(
                ['name' => $role->value],
                ['description' => $description],
            );
        }

        $permissions = [
            ['name' => 'users.manage', 'description' => 'Mengelola pengguna'],
            ['name' => 'audit-logs.view', 'description' => 'Melihat audit log'],
            ['name' => 'ontology.view', 'description' => 'Melihat metadata ontologi'],
            ['name' => 'persons.view', 'description' => 'Melihat data penduduk'],
            ['name' => 'persons.create', 'description' => 'Menambah data penduduk'],
            ['name' => 'persons.update', 'description' => 'Mengubah data penduduk'],
            ['name' => 'persons.delete', 'description' => 'Menghapus data penduduk'],
            ['name' => 'sources.view', 'description' => 'Melihat sumber data'],
            ['name' => 'system.view', 'description' => 'Melihat status sistem'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['name' => $permission['name']], $permission);
        }

        $all = Permission::query()->pluck('id', 'name');
        Role::query()->where('name', RoleName::Admin->value)->first()?->permissions()->sync($all->values()->all());
        Role::query()->where('name', RoleName::User->value)->first()?->permissions()->sync([]);
    }
}
