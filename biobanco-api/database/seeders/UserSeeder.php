<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // 1. Criar as Permissões baseadas no teu sidebar.js
        $permissions = [
            'dashboard.view',
            'samples.view',
            'samples.create',
            'samples.edit',
            'samples.delete',
            'freezers.view',
            'freezers.manage',
            'processing.view',
            'processing.create',
            'equipment.view',
            'equipment.manage',
            'problems.view',
            'problems.create',
            'problems.manage',
            'users.manage',
            'reports.view',
            'settings.view',
            'contracts.view',
            'contracts.manage',
            'website.view',
            'website.manage',
            'website.inbox.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all());

        // 2. Criar Utilizador Administrador (Suchy)
        $admin = User::updateOrCreate(
            ['login' => 'suchy'], // Chave de busca
            [
                'name' => 'Suchy Zucule',
                'email' => 'admin@mhn.uem.mz',
                'password' => Hash::make('admin123'), // Cuidado: isto vai resetar a password
                'profile' => 'Administrador',
                'is_active' => true
            ]
        );
        $admin->syncRoles([$adminRole]);
        $admin->syncPermissions(Permission::all());


        $tecnico = User::updateOrCreate(
            ['login' => 'tecnico.laboratorio'],
            [
                'name' => 'Técnico de Lab',
                'email' => 'tecnico@mhn.uem.mz',
                'password' => Hash::make('tech123'),
                'profile' => 'tecnico',
                'is_active' => true
            ]
        );
        $tecnico->syncPermissions([
            'dashboard.view',
            'equipment.view',
            'problems.view',
            'problems.create'
        ]);
    }
}
