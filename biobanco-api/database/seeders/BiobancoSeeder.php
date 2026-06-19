<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Freezer;
use App\Models\Container;
use App\Models\Sample;
use App\Models\Processing;
use Illuminate\Support\Facades\Hash;

class BiobancoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Criar Utilizador Administrador (O seu Dr. Marci)
        $admin = User::create([
            'name' => 'Suchy Ailton Zucule',
            'login' => 'suchy',
            'password' => Hash::make('password'),
            'email' => 'suchyailton@gmail.com',
            'profile' => 'admin',
            'is_active' => true
        ]);

        // 2. Criar uma Geleira de Amostras Processadas
        $freezer = Freezer::create([
            'name' => 'Ultra-Freezer GL-02',
            'code' => 'GL-02',
            'temperature' => -80.00,
            'type' => 'processada',
            'location' => 'Laboratório de Genética',
            'is_active' => true
        ]);

        // 3. Criar a Estrutura Física (Cacifo -> Gaveta)
        $cacifo = Container::create([
            'freezer_id' => $freezer->id,
            'parent_id' => null,
            'category' => 'cacifo',
            'name' => 'Cacifo A'
        ]);

        $gaveta = Container::create([
            'freezer_id' => $freezer->id,
            'parent_id' => $cacifo->id,
            'category' => 'gaveta',
            'name' => 'Gaveta 01'
        ]);

        // Criar 5 Slots (onde as amostras ficam)
        for ($i = 1; $i <= 5; $i++) {
            $slot = Container::create([
                'freezer_id' => $freezer->id,
                'parent_id' => $gaveta->id,
                'category' => 'slot',
                'name' => "Slot " . str_pad($i, 2, '0', STR_PAD_LEFT)
            ]);

            // 4. Criar uma Amostra para o Slot 01
            if ($i == 1) {
                $sample = Sample::create([
                    'field_code' => 'GOR-2026-X1',
                    'lab_code' => 'MHNM-001',
                    'sample_type' => 'Tecido',
                    'species' => 'Panthera leo',
                    'sex' => 'Macho',
                    'age' => 'Adulto',
                    'origin' => 'Parque da Gorongosa',
                    'provider' => 'Equipa Conservação',
                    'collected_at' => now(),
                    'container_id' => $slot->id,
                    'status' => 'processada',
                    'user_id' => $admin->id
                ]);

                // 5. Criar um Processamento (Extração) para esta amostra
                Processing::create([
                    'sample_id' => $sample->id,
                    'extraction_type' => 'DNA Genómico',
                    'protocol' => 'Qiagen DNeasy Kit',
                    'volume' => 50.00,
                    'concentration' => 125.50,
                    'ratio_260_280' => 1.85, // Sucesso
                    'lab_notes' => 'Extração limpa, sem degradação.',
                    'user_id' => $admin->id
                ]);
            }
        }

        // 6. Criar uma Geleira com Alerta Crítico (como no seu print)
        Freezer::create([
            'name' => 'Geleira de Apoio GL-04',
            'code' => 'GL-04',
            'temperature' => -17.2, // Temperatura alta para um freezer de -20
            'type' => 'nao_processada',
            'location' => 'Sala de Triagem',
            'is_active' => true
        ]);
    }
}