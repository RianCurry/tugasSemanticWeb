<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            $now = now();

            $adminId = DB::table('roles')->where('name', 'admin')->value('id');
            if (! $adminId) {
                $adminId = DB::table('roles')->insertGetId([
                    'name' => 'admin',
                    'description' => 'Administrator sistem',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $userId = DB::table('roles')->where('name', 'user')->value('id');
            if (! $userId) {
                $userId = DB::table('roles')->insertGetId([
                    'name' => 'user',
                    'description' => 'Pengguna terdaftar',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $legacyAdminRoles = DB::table('roles')
                ->whereIn('name', ['super_admin', 'administrator', 'admin_instansi'])
                ->pluck('id');

            if ($legacyAdminRoles->isNotEmpty()) {
                $userIds = DB::table('user_roles')->whereIn('role_id', $legacyAdminRoles)->pluck('user_id')->unique();
                foreach ($userIds as $uid) {
                    DB::table('user_roles')->updateOrInsert(
                        ['user_id' => $uid, 'role_id' => $adminId],
                        ['created_at' => $now, 'updated_at' => $now]
                    );
                }
            }

            // Legacy non-admin roles (operator/data_manager/researcher) are intentionally NOT auto-mapped.
            // Admin must review these accounts before granting access.
        });
    }

    public function down(): void
    {
        // Non-destructive: keep user/admin roles. Legacy role restoration requires manual review.
    }
};
