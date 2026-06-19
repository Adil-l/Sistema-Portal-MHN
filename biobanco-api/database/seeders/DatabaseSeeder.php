<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Equipment;
use App\Models\Freezer;
use App\Models\Container;
use App\Models\Sample;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
// Importar os modelos do Spatie
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB; // Adicione esta linha

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // // 1. LIMPEZA TOTAL (Incluindo tabelas de permissões)
        // Schema::disableForeignKeyConstraints();
        // \DB::table('role_has_permissions')->truncate();
        // \DB::table('model_has_roles')->truncate();
        // \DB::table('model_has_permissions')->truncate();
        // \DB::table('roles')->truncate();
        // \DB::table('permissions')->truncate();
        // Sample::truncate();
        // Container::truncate();
        // Freezer::truncate();
        // Equipment::truncate();
        // User::truncate();
        // Schema::enableForeignKeyConstraints();

        // // 2. CRIAR PERMISSÕES DO SISTEMA
        // $permissions = [
        //     'dashboard.view',
        //     'samples.view', 'samples.create', 'samples.edit', 'samples.delete',
        //     'freezers.view', 'freezers.manage',
        //     'processing.view', 'processing.create',
        //     'equipment.view', 'equipment.manage',
        //     'reports.view', 'users.manage', 'settings.view'
        // ];

        // foreach ($permissions as $p) {
        //     Permission::create(['name' => $p, 'guard_name' => 'web']);
        // }

        // // 3. CRIAR ROLE ADMIN E DAR TODAS AS PERMISSÕES
        // $adminRole = Role::create(['name' => 'Admin']);
        // $adminRole->givePermissionTo(Permission::all());

        // // 4. CRIAR UTILIZADOR (Suchy Zucule) E ATRIBUIR ROLE
        // $admin = User::create([
        //     'name'     => 'Suchy Zucule',
        //     'login'    => 'suchy',
        //     'email'    => 'suchyailton@gmial.com',
        //     'password' => Hash::make('123456'),
        //     'profile'  => 'admin',
        //     'is_active' => true,
        // ]);
        
        // // Atribui o cargo de Admin ao Suchy
        // $admin->assignRole($adminRole);

        // // 5. EQUIPAMENTOS (Mantém o teu código...)
        // $equips = [
        //     ['Centrífuga de Bancada', 'Laboratório', 'PAT-2026-001', 'Operacional'],
        //     ['Termociclador PCR', 'Genética', 'PAT-2026-002', 'Operacional'],
        // ];
        // foreach ($equips as $e) {
        //     Equipment::create(['name' => $e[0], 'type' => $e[1], 'patrimony_id' => $e[2], 'status' => $e[3], 'is_active' => true]);
        // }

        // // 4. GELEIRAS E HIERARQUIA DE CONTAINERS
        // // Criamos 2 tipos: uma para processadas e outra para não processadas
        // $f1 = Freezer::create([
        //     'name'        => 'Ultra-Freezer UF-80',
        //     'code'        => 'GE-001',
        //     'temperature' => -80.0,
        //     'type'        => 'processada',
        //     'location'    => 'Laboratório A',
        //     'is_active'   => true
        // ]);

        // $f2 = Freezer::create([
        //     'name'        => 'Combinado Bio-20',
        //     'code'        => 'GE-002',
        //     'temperature' => -20.0,
        //     'type'        => 'nao_processada',
        //     'location'    => 'Laboratório B',
        //     'is_active'   => true
        // ]);

        // // Gerar estrutura para as duas geleiras
        // foreach ([$f1, $f2] as $freezer) {
        //     foreach (['A', 'B'] as $letra) {
        //         $cacifo = Container::create([
        //             'freezer_id' => $freezer->id,
        //             'name'       => "Cacifo $letra",
        //             'category'   => 'cacifo'
        //         ]);

        //         for ($i = 1; $i <= 3; $i++) {
        //             Container::create([
        //                 'freezer_id' => $freezer->id,
        //                 'parent_id'  => $cacifo->id,
        //                 'name'       => "Gaveta $i",
        //                 'category'   => 'gaveta'
        //             ]);
        //         }
        //     }
        // }

        // // 5. AMOSTRAS (Dados biológicos reais)
        // $gaveta1 = Container::where('category', 'gaveta')->first();
        // $gaveta2 = Container::where('category', 'gaveta')->skip(5)->first();

        // $amostras = [
        //     ['Panthera leo', 'Tecido', 'M', 'Gorongosa', $gaveta1->id],
        //     ['Loxodonta africana', 'Sangue', 'F', 'Maputo Reserve', $gaveta1->id],
        //     ['Crocodylus niloticus', 'Ecto', 'M', 'Limpopo', $gaveta2->id],
        //     ['Acinonyx jubatus', 'Fezes', 'F', 'Niassa', $gaveta2->id],
        //     ['Mamba preta', 'Tecido', 'I', 'Inhambane', $gaveta1->id],
        //     ['Hippopotamus amphibius', 'Sangue', 'M', 'Zambeze', $gaveta2->id],
        // ];

        // foreach ($amostras as $index => $a) {
        //     Sample::create([
        //         'field_code'   => 'FIELD-' . (500 + $index),
        //         'lab_code'     => 'MHN-' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
        //         'sample_type'  => $a[1],
        //         'species'      => $a[0],
        //         'sex'          => $a[2],
        //         'age'          => 'Adulto',
        //         'origin'       => $a[3],
        //         'provider'     => 'Expedição Museu',
        //         'collected_at' => now()->subMonths(rand(1, 12)),
        //         'container_id' => $a[4],
        //         'status'       => rand(0,1) ? 'processada' : 'nao_processada',
        //         'user_id'      => $admin->id
        //     ]);
        // }
        $this->call([
            UserSeeder::class,
            RealDataSeeder::class,
        ]);
    }
}
