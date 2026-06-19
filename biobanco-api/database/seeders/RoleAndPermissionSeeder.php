<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Collection;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Limpar cache de permissões
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Definir a lista de permissões (conforme discutimos)
        $permissions = [
            // Dashboard
            'dashboard.view',
            // Amostras
            'samples.view', 'samples.create', 'samples.edit', 'samples.delete',
            // Geleiras
            'freezers.view', 'freezers.manage',
            // Processamento
            'processing.view', 'processing.create',
            // Equipamentos
            'equipment.view', 'equipment.manage',
            // Problemas
            'problems.view', 'problems.create', 'problems.manage',
            // Administração
            'reports.view', 'users.manage', 'settings.view',
            // Contratos
            'contracts.view', 'contracts.manage',
            // Website
            'website.view', 'website.manage', 'website.inbox.manage',
        ];

        // 3. Criar cada permissão no banco
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 4. Criar a Role "Admin" e manter todas as permissões em sincronia
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $adminRole->syncPermissions(Permission::all());

        // 5. Atribuir o papel administrativo a contas de administração conhecidas
        User::query()
            ->whereIn('login', ['admin', 'admin.demo', 'suchy'])
            ->orWhereIn('profile', ['Administrador', 'admin', 'Admin'])
            ->get()
            ->each(function (User $user) use ($adminRole) {
                $user->syncRoles([$adminRole]);
            });

        // 6. Garantir permissões directas para contas demo que não são admin
        $directPermissions = Collection::make([
            'relatorios.demo' => ['dashboard.view', 'reports.view', 'contracts.view', 'problems.view'],
            'tecnico.demo' => ['dashboard.view', 'freezers.view', 'processing.view', 'equipment.view', 'problems.view', 'problems.create'],
        ]);

        $directPermissions->each(function (array $permissions, string $login) {
            $user = User::where('login', $login)->first();
            if ($user) {
                $user->syncPermissions($permissions);
            }
        });
    }
}
