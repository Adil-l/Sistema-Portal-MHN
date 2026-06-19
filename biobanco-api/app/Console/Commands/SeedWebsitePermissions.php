<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class SeedWebsitePermissions extends Command
{
    protected $signature   = 'biobank:seed-website-permissions';
    protected $description = 'Cria as permissões do Website e atribui aos Administradores';

    public function handle()
    {
        $perms = [
            'website.view',
            'website.manage',
            'website.inbox.manage',
        ];

        foreach ($perms as $perm) {
            $p = Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
            $this->info(($p->wasRecentlyCreated ? 'Criada' : 'Já existia') . ": {$perm}");
        }

        // Atribuir a todos os Administradores
        $admins = User::where('profile', 'Administrador')->get();
        foreach ($admins as $admin) {
            $admin->givePermissionTo($perms);
            $this->info("Permissões atribuídas a: {$admin->name}");
        }

        $this->call('permission:cache-reset');
        $this->info('Cache limpo. Concluído!');
    }
}