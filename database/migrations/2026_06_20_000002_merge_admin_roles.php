<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('roles') || ! Schema::hasTable('users')) {
            return;
        }

        $now = now();
        $adminRoleId = DB::table('roles')->where('slug', 'admin')->value('id');

        if (! $adminRoleId) {
            $adminRoleId = DB::table('roles')->insertGetId([
                'name' => 'Admin',
                'slug' => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } else {
            DB::table('roles')
                ->where('id', $adminRoleId)
                ->update([
                    'name' => 'Admin',
                    'updated_at' => $now,
                ]);
        }

        $legacyRoleIds = DB::table('roles')
            ->whereIn('slug', ['super_admin', 'school_admin'])
            ->pluck('id')
            ->all();

        if ($legacyRoleIds) {
            DB::table('users')
                ->whereIn('role_id', $legacyRoleIds)
                ->update([
                    'role_id' => $adminRoleId,
                    'updated_at' => $now,
                ]);
        }

        DB::table('roles')
            ->whereIn('slug', ['super_admin', 'school_admin'])
            ->delete();
    }

    public function down(): void
    {
        // Intentionally do not recreate removed legacy admin roles.
    }
};
