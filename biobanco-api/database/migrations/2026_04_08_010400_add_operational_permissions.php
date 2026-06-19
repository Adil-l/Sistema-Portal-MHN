<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!DB::getSchemaBuilder()->hasTable('permissions')) {
            return;
        }

        $guardName = 'web';
        $permissions = [
            'problems.view',
            'problems.create',
            'problems.manage',
            'contracts.view',
            'contracts.manage',
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['name' => $permission, 'guard_name' => $guardName],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        if (DB::getSchemaBuilder()->hasTable('roles')) {
            $adminRoleId = DB::table('roles')->where('name', 'Admin')->value('id');
            if ($adminRoleId) {
                $permissionIds = DB::table('permissions')
                    ->whereIn('name', $permissions)
                    ->pluck('id');

                foreach ($permissionIds as $permissionId) {
                    DB::table('role_has_permissions')->updateOrInsert([
                        'permission_id' => $permissionId,
                        'role_id' => $adminRoleId,
                    ]);
                }
            }
        }

        if (DB::getSchemaBuilder()->hasTable('users')) {
            $problemPermissionIds = DB::table('permissions')
                ->whereIn('name', ['problems.view', 'problems.create'])
                ->pluck('id');

            $adminPermissionIds = DB::table('permissions')
                ->whereIn('name', $permissions)
                ->pluck('id');

            $adminIds = DB::table('users')
                ->whereIn('profile', ['Administrador', 'admin'])
                ->pluck('id');

            foreach ($adminIds as $adminId) {
                foreach ($adminPermissionIds as $permissionId) {
                    DB::table('model_has_permissions')->updateOrInsert([
                        'permission_id' => $permissionId,
                        'model_type' => 'App\\Models\\User',
                        'model_id' => $adminId,
                    ]);
                }
            }

            $technicianIds = DB::table('users')
                ->whereIn('profile', ['Técnico', 'tecnico'])
                ->pluck('id');

            foreach ($technicianIds as $technicianId) {
                foreach ($problemPermissionIds as $permissionId) {
                    DB::table('model_has_permissions')->updateOrInsert([
                        'permission_id' => $permissionId,
                        'model_type' => 'App\\Models\\User',
                        'model_id' => $technicianId,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        if (!DB::getSchemaBuilder()->hasTable('permissions')) {
            return;
        }

        $permissions = [
            'problems.view',
            'problems.create',
            'problems.manage',
            'contracts.view',
            'contracts.manage',
        ];

        $ids = DB::table('permissions')->whereIn('name', $permissions)->pluck('id');

        if ($ids->isNotEmpty() && DB::getSchemaBuilder()->hasTable('role_has_permissions')) {
            DB::table('role_has_permissions')->whereIn('permission_id', $ids)->delete();
        }

        if ($ids->isNotEmpty() && DB::getSchemaBuilder()->hasTable('model_has_permissions')) {
            DB::table('model_has_permissions')->whereIn('permission_id', $ids)->delete();
        }

        DB::table('permissions')->whereIn('name', $permissions)->delete();
    }
};
