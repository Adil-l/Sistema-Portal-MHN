<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Equipment;
use App\Models\Freezer;
use App\Models\Container;
use App\Models\Sample;
use App\Models\ProblemReport;
use App\Models\ContractTerm;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DevDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('login', 'suchy')->first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Suchy Zucule',
                'login' => 'suchy',
                'email' => 'admin@mhn.uem.mz',
                'password' => Hash::make('admin123'),
                'profile' => 'admin',
                'is_active' => true
            ]);
        }

        // 1. Equipamentos
        $equips = [
            ['Centrífuga de Alta Velocidade', 'Laboratório', 'PAT-2026-X1', 'Operacional'],
            ['Sequenciador DNA Oxford Nanopore', 'Genética', 'PAT-2026-X2', 'Em Manutenção'],
            ['Microscópio Eletrónico', 'Morfologia', 'PAT-2026-X3', 'Operacional'],
            ['Termociclador QuantStudio 5', 'PCR Real-Time', 'PAT-2026-X4', 'Operacional'],
        ];
        foreach ($equips as $e) {
            Equipment::updateOrCreate(['patrimony_id' => $e[2]], [
                'name' => $e[0],
                'type' => $e[1],
                'status' => $e[3],
                'is_active' => true
            ]);
        }

        // 2. Geleiras e Containers
        $f1 = Freezer::updateOrCreate(['code' => 'UF-01'], [
            'name' => 'Ultra-Freezer -80°C A',
            'temperature' => -80.0,
            'type' => 'processada',
            'location' => 'Sala de Frio 1',
            'is_active' => true
        ]);

        $f2 = Freezer::updateOrCreate(['code' => 'GE-02'], [
            'name' => 'Combinado Bio-20°C B',
            'temperature' => -20.0,
            'type' => 'nao_processada',
            'location' => 'Laboratório B',
            'is_active' => true
        ]);

        foreach ([$f1, $f2] as $freezer) {
            for ($i = 1; $i <= 2; $i++) {
                $cacifo = Container::updateOrCreate(
                    ['freezer_id' => $freezer->id, 'name' => "Cacifo $i", 'category' => 'cacifo'],
                    ['parent_id' => null]
                );
                for ($j = 1; $j <= 3; $j++) {
                    Container::updateOrCreate(
                        ['freezer_id' => $freezer->id, 'parent_id' => $cacifo->id, 'name' => "Gaveta $j", 'category' => 'gaveta']
                    );
                }
            }
        }

        // 3. Amostras
        Sample::truncate();
        $gavetas = Container::where('category', 'gaveta')->pluck('id')->toArray();
        $especies = [
            ['Panthera leo', 'Tecido'], ['Loxodonta africana', 'Sangue'], 
            ['Crocodylus niloticus', 'Ecto'], ['Acinonyx jubatus', 'Fezes'],
            ['Hippopotamus amphibius', 'Outro'], ['Dendroaspis polylepis', 'Tecido']
        ];

        for ($i = 1; $i <= 15; $i++) {
            $sp = $especies[array_rand($especies)];
            Sample::create([
                'field_code' => 'FLD-'.(1000+$i),
                'lab_code' => 'MHN-S-'.str_pad($i, 5, '0', STR_PAD_LEFT),
                'sample_type' => $sp[1],
                'species' => $sp[0],
                'sex' => ['M', 'F', 'I'][rand(0, 2)],
                'age' => 'Adulto',
                'origin' => ['Gorongosa', 'Niassa', 'Maputo', 'Limpopo', 'Bazaruto'][rand(0, 4)],
                'provider' => 'Expedição Museu 2026',
                'collected_at' => now()->subDays(rand(10, 300)),
                'container_id' => $gavetas[array_rand($gavetas)],
                'status' => rand(0, 1) ? 'processada' : 'nao_processada',
                'is_published' => rand(0, 1),
                'user_id' => $admin->id
            ]);
        }

        // 4. Problemas (Problem Reports)
        DB::table('problem_reports')->truncate();
        ProblemReport::create([
            'type' => 'Equipamento',
            'description' => 'A centrífuga está a fazer um ruído excessivo durante a rotação máxima.',
            'status' => 'open',
            'reported_by' => $admin->id,
            'metadata' => json_encode(['equipment_id' => Equipment::first()->id])
        ]);

        // 5. Contratos (Contract Terms)
        DB::table('contract_terms')->truncate();
        ContractTerm::create([
            'title' => 'Acordo de Transferência de Material (MTA) - Universidade de Oxford',
            'content' => 'Termos e condições para o estudo genético de felinos de Moçambique.',
            'is_active' => true,
            'created_by' => $admin->id
        ]);

        // 6. Website: Notícias
        DB::table('news')->truncate();
        DB::table('news')->insert([
            [
                'title' => 'Nova Descoberta na Reserva Especial de Maputo',
                'date' => now()->format('Y-m-d'),
                'content' => '<p>Uma equipa conjunta do MHN e da UEM descobriu evidências de uma subespécie única na região sul...</p>',
                'is_published' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'title' => 'Expansão do Biobanco para o Norte de Moçambique',
                'date' => now()->subDays(5)->format('Y-m-d'),
                'content' => '<p>O Biobanco iniciou a instalação de postos de recolha avançados para preservar a biodiversidade do Niassa...</p>',
                'is_published' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // 7. Website: Artigos
        DB::table('articles')->truncate();
        DB::table('articles')->insert([
            [
                'title' => 'Genómica de Conservação do Leão Africano em Moçambique',
                'authors' => 'Silva, M., Costa, A., et al.',
                'year' => 2024,
                'is_public' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        // 8. Website: Galeria
        DB::table('gallery')->truncate();
        DB::table('gallery')->insert([
            ['title' => 'Laboratório de Genética', 'image' => 'gallery/lab.jpg', 'visibility' => 'public', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Expedição Campo 2026', 'image' => 'gallery/field.jpg', 'visibility' => 'public', 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Equipa Biobanco', 'image' => 'gallery/team.jpg', 'visibility' => 'public', 'created_at' => now(), 'updated_at' => now()]
        ]);
    }
}
