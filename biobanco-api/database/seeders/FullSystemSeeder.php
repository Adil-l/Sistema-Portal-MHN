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
use App\Models\Loan;
use App\Models\Donation;
use App\Models\Article;
use App\Models\News;
use App\Models\Gallery;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class FullSystemSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'samples.view', 'samples.create', 'samples.edit', 'samples.delete',
            'freezers.view', 'freezers.manage',
            'processing.view', 'processing.create',
            'equipment.view', 'equipment.manage',
            'problems.view', 'problems.create', 'problems.manage',
            'reports.view', 'users.manage', 'settings.view',
            'contracts.view', 'contracts.manage',
            'website.view', 'website.manage', 'website.inbox.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $adminRole->syncPermissions(Permission::all());

        // Ensure admin exists
        $admin = User::updateOrCreate(['login' => 'suchy'], [
            'name' => 'Suchy Zucule',
            'email' => 'admin@mhn.uem.mz',
            'password' => Hash::make('admin123'),
            'profile' => 'Administrador',
            'is_active' => true
        ]);
        $admin->syncRoles([$adminRole]);
        $admin->syncPermissions(Permission::all());

        // 1. Equipamentos (~10)
        Equipment::truncate();
        $equips = [
            ['Centrífuga de Alta Velocidade', 'Laboratório', 'PAT-2026-X01', 'Operacional'],
            ['Sequenciador DNA Oxford Nanopore', 'Genética', 'PAT-2026-X02', 'Em Manutenção'],
            ['Microscópio Eletrónico Zeiss', 'Morfologia', 'PAT-2026-X03', 'Operacional'],
            ['Termociclador QuantStudio 5', 'PCR Real-Time', 'PAT-2026-X04', 'Operacional'],
            ['Autoclave Vertical', 'Esterilização', 'PAT-2026-X05', 'Operacional'],
            ['Balança de Precisão', 'Análise', 'PAT-2026-X06', 'Operacional'],
            ['Agitador Magnético', 'Laboratório', 'PAT-2026-X07', 'Operacional'],
            ['Banho-Maria Digital', 'Laboratório', 'PAT-2026-X08', 'Aguardando Peças'],
            ['Capela de Fluxo Laminar', 'Genética', 'PAT-2026-X09', 'Operacional'],
            ['Incubadora CO2', 'Cultivo', 'PAT-2026-X10', 'Operacional'],
        ];
        foreach ($equips as $e) {
            Equipment::create([
                'name' => $e[0],
                'type' => $e[1],
                'patrimony_id' => $e[2],
                'status' => $e[3],
                'is_active' => true
            ]);
        }

        // 2. Geleiras (~5) e Containers (10-20)
        Freezer::truncate();
        Container::truncate();
        $freezersData = [
            ['Ultra-Freezer -80°C A', 'UF-01', -81.2, 'processada', 'Sala de Frio 1'],
            ['Ultra-Freezer -80°C B', 'UF-02', -79.5, 'processada', 'Sala de Frio 1'],
            ['Combinado Bio -20°C', 'GE-01', -22.0, 'nao_processada', 'Laboratório B'],
            ['Geleira de Amostras Vivas', 'GE-02', 4.5, 'nao_processada', 'Recepção'],
            ['Contentor de Azoto Líquido', 'AL-01', -196.0, 'processada', 'Sala de Frio 2'],
        ];

        foreach ($freezersData as $fData) {
            $freezer = Freezer::create([
                'name' => $fData[0],
                'code' => $fData[1],
                'temperature' => $fData[2],
                'type' => $fData[3],
                'location' => $fData[4],
                'is_active' => true
            ]);

            // Criar containers para cada freezer
            $numCacifos = rand(2, 4);
            for ($i = 1; $i <= $numCacifos; $i++) {
                $cacifo = Container::create([
                    'freezer_id' => $freezer->id,
                    'name' => "Cacifo ".chr(64 + $i),
                    'category' => 'cacifo'
                ]);
                
                $numGavetas = rand(2, 5);
                for ($j = 1; $j <= $numGavetas; $j++) {
                    Container::create([
                        'freezer_id' => $freezer->id,
                        'parent_id' => $cacifo->id,
                        'name' => "Gaveta $j",
                        'category' => 'gaveta'
                    ]);
                }
            }
        }

        // 3. Amostras (~40 para encher bem o dashboard)
        Sample::truncate();
        $gavetas = Container::where('category', 'gaveta')->pluck('id')->toArray();
        $especies = [
            ['Panthera leo', 'Mammalia', 'Tecido'],
            ['Loxodonta africana', 'Mammalia', 'Sangue'], 
            ['Crocodylus niloticus', 'Reptilia', 'Ecto'],
            ['Acinonyx jubatus', 'Mammalia', 'Fezes'],
            ['Hippopotamus amphibius', 'Mammalia', 'Outro'],
            ['Dendroaspis polylepis', 'Reptilia', 'Tecido'],
            ['Bubo africanus', 'Aves', 'Pelo'],
            ['Aquila rapax', 'Aves', 'Sangue'],
            ['Python natalensis', 'Reptilia', 'Tecido'],
            ['Syncerus caffer', 'Mammalia', 'Fezes'],
        ];

        for ($i = 1; $i <= 40; $i++) {
            $sp = $especies[array_rand($especies)];
            Sample::create([
                'field_code' => 'FLD-'.(2000+$i),
                'lab_code' => 'MHN-S-'.str_pad($i, 5, '0', STR_PAD_LEFT),
                'sample_type' => $sp[2],
                'species' => $sp[0],
                'species_class' => $sp[1],
                'sex' => ['M', 'F', 'I'][rand(0, 2)],
                'age' => ['Adulto', 'Juvenil', 'Cria'][rand(0, 2)],
                'origin' => ['Gorongosa', 'Niassa', 'Maputo', 'Limpopo', 'Bazaruto', 'Quirimbas', 'Tete'][rand(0, 6)],
                'provider' => 'Expedição Museu ' . rand(2020, 2026),
                'collected_at' => now()->subDays(rand(10, 800))->format('Y-m-d'),
                'container_id' => $gavetas[array_rand($gavetas)],
                'status' => ['processada', 'nao_processada', 'emprestada'][rand(0, 2)],
                'evaluation' => ['Bom', 'Regular', 'Mau'][rand(0, 2)],
                'is_published' => rand(0, 1),
                'user_id' => $admin->id,
                'latitude' => -25.96 + (rand(-500, 500) / 100),
                'longitude' => 32.58 + (rand(-500, 500) / 100),
                'public_visibility_settings' => json_encode([
                    'show_species' => true,
                    'show_origin' => true,
                    'show_date' => rand(0, 1) == 1,
                    'show_coordinates' => rand(0, 1) == 1
                ])
            ]);
        }

        // 4. Problemas (~10)
        ProblemReport::truncate();
        $problemTypes = ['Equipamento', 'Infraestrutura', 'Software', 'Outro'];
        for ($i = 1; $i <= 10; $i++) {
            ProblemReport::create([
                'type' => $problemTypes[array_rand($problemTypes)],
                'description' => "Descrição do problema fictício número $i reportado para testes do sistema.",
                'status' => ['open', 'resolved'][rand(0, 1)],
                'reported_by' => $admin->id,
                'metadata' => ['equipment_id' => Equipment::inRandomOrder()->first()->id]
            ]);
        }

        // 5. Contratos (Termos, Empréstimos, Doações - pelo menos 5 cada)
        ContractTerm::truncate();
        for ($i = 1; $i <= 6; $i++) {
            ContractTerm::create([
                'title' => "Termo de Compromisso $i - Parceria Académica",
                'content' => "Conteúdo detalhado do contrato número $i para fins de demonstração do sistema Biobanco.",
                'is_active' => rand(0, 1),
                'created_by' => $admin->id
            ]);
        }

        Loan::truncate();
        DB::table('loan_sample')->truncate();
        for ($i = 1; $i <= 6; $i++) {
            $loan = Loan::create([
                'title' => "Empréstimo Científico $i",
                'borrowed_to' => "Universidade de Coimbra - Dept. Biologia",
                'loan_date' => now()->subMonths(rand(1, 6))->format('Y-m-d'),
                'due_date' => now()->addMonths(rand(1, 6))->format('Y-m-d'),
                'contact_name' => "Prof. Dr. Alberto Fonseca",
                'contact_email' => "alberto@univ.pt",
                'is_active' => rand(0, 1),
                'created_by' => $admin->id,
                'updated_by' => $admin->id
            ]);
            $loan->samples()->sync(Sample::inRandomOrder()->limit(3)->pluck('id')->unique()->values());
        }

        Donation::truncate();
        for ($i = 1; $i <= 6; $i++) {
            Donation::create([
                'donated_to' => "Parque Nacional da Gorongosa",
                'donation_date' => now()->subMonths(rand(1, 12))->format('Y-m-d'),
                'description' => "Doação de amostras excedentes para fins de educação e sensibilização comunitária.",
                'contact_name' => "Dra. Maria Joana",
                'contact_email' => "maria.j@gorongosa.org",
                'created_by' => $admin->id,
                'updated_by' => $admin->id
            ]);
        }

        // 6. Website: Notícias (~5)
        DB::table('news')->truncate();
        for ($i = 1; $i <= 5; $i++) {
            DB::table('news')->insert([
                'title' => "Notícia de Destaque $i - Avanços no Biobanco",
                'date' => now()->subDays(rand(1, 30))->format('Y-m-d'),
                'content' => "<p>Este é o conteúdo detalhado da notícia $i. O Biobanco Nacional de História Natural continua a expandir as suas capacidades tecnológicas e científicas...</p>",
                'is_published' => 1,
                'status' => 'published',
                'published_at' => now()->subDays(rand(1, 30)),
                'created_at' => now(),
                'updated_at' => now(),
                'image' => "news/news_$i.jpg"
            ]);
        }

        // 7. Website: Artigos (com imagem de capa)
        Article::truncate();
        for ($i = 1; $i <= 5; $i++) {
            Article::create([
                'title' => "Artigo Científico Publicado $i",
                'authors' => "Silva, M., Zucule, S., et al.",
                'year' => rand(2020, 2026),
                'is_public' => 1,
                'status' => 'public',
                'published_at' => now()->subDays(rand(1, 60)),
                'image' => "articles/cover_$i.jpg",
                'description' => "Resumo do artigo científico número $i que descreve as descobertas genéticas em populações isoladas.",
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // 8. Website: Galeria (+2 itens)
        Gallery::truncate();
        $galleryItems = [
            ['Laboratório de Genética', 'gallery/lab.jpg'],
            ['Expedição Campo 2026', 'gallery/field.jpg'],
            ['Equipa Biobanco', 'gallery/team.jpg'],
            ['Novo Equipamento', 'gallery/equip.jpg'],
            ['Inauguração Sala de Frio', 'gallery/cold.jpg'],
        ];
        foreach ($galleryItems as $item) {
            Gallery::create([
                'title' => $item[0],
                'image' => $item[1],
                'visibility' => 'public',
                'order' => rand(1, 10)
            ]);
        }
        Schema::enableForeignKeyConstraints();
    }
}
