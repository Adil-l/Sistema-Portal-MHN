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
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

/**
 * RealDataSeeder
 * Limpa todos os dados (EXCETO utilizadores/papéis/permissões) e popula o
 * sistema + portal com dados realistas da fauna de Moçambique, com imagens.
 */
class RealDataSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // ── Permissões + papel Admin + utilizador admin (NÃO apaga utilizadores) ─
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

        $admin = User::updateOrCreate(['login' => 'suchy'], [
            'name' => 'Suchy Zucule',
            'email' => 'admin@mhn.uem.mz',
            'password' => Hash::make('admin123'),
            'profile' => 'Administrador',
            'is_active' => true,
        ]);
        $admin->syncRoles([$adminRole]);
        $admin->syncPermissions(Permission::all());
        $adminId = $admin->id;

        // ── Banco de imagens reais (galeria) e PDFs existentes ────────────────
        $imgPool = $this->files(storage_path('app/public/gallery'), '/\.(jpe?g|png|webp)$/i', 'gallery/');
        if (empty($imgPool)) { $imgPool = ['gallery/placeholder.jpg']; }
        $pdfPool = $this->files(storage_path('app/public/articles'), '/\.pdf$/i', 'articles/');
        $img = fn (int $i) => $imgPool[$i % count($imgPool)];
        $rimg = fn () => $imgPool[array_rand($imgPool)];

        // ── 1. EQUIPAMENTOS ───────────────────────────────────────────────────
        Equipment::truncate();
        $equips = [
            ['Sequenciador Oxford Nanopore MinION', 'Genética', 'MHN-EQ-001', 'Operacional'],
            ['Termociclador Applied Biosystems QuantStudio 5', 'PCR Real-Time', 'MHN-EQ-002', 'Operacional'],
            ['Termociclador Convencional ProFlex', 'PCR', 'MHN-EQ-003', 'Operacional'],
            ['Centrífuga Refrigerada Eppendorf 5430R', 'Laboratório', 'MHN-EQ-004', 'Operacional'],
            ['Espectrofotómetro NanoDrop One', 'Quantificação', 'MHN-EQ-005', 'Operacional'],
            ['Sistema de Electroforese Bio-Rad', 'Análise', 'MHN-EQ-006', 'Operacional'],
            ['Capela de Fluxo Laminar Class II', 'Biossegurança', 'MHN-EQ-007', 'Operacional'],
            ['Autoclave Vertical 75L', 'Esterilização', 'MHN-EQ-008', 'Operacional'],
            ['Balança Analítica Sartorius', 'Análise', 'MHN-EQ-009', 'Operacional'],
            ['Microscópio Estereoscópico Leica', 'Morfologia', 'MHN-EQ-010', 'Em Manutenção'],
            ['Lupa Binocular Olympus', 'Morfologia', 'MHN-EQ-011', 'Operacional'],
            ['Banho-Maria Digital Memmert', 'Laboratório', 'MHN-EQ-012', 'Aguardando Peças'],
        ];
        foreach ($equips as $e) {
            Equipment::create(['name' => $e[0], 'type' => $e[1], 'patrimony_id' => $e[2], 'status' => $e[3], 'is_active' => true]);
        }

        // ── 2. GELEIRAS + CONTAINERS ──────────────────────────────────────────
        Freezer::truncate();
        Container::truncate();
        $freezersData = [
            ['Ultra-Freezer -80°C A', 'UF-01', -80.4, 'processada', 'Sala de Frio 1'],
            ['Ultra-Freezer -80°C B', 'UF-02', -79.8, 'processada', 'Sala de Frio 1'],
            ['Arca Congeladora -20°C', 'GE-01', -20.5, 'nao_processada', 'Laboratório de Genética'],
            ['Frigorífico de Amostras +4°C', 'GE-02', 4.2, 'nao_processada', 'Recepção de Amostras'],
            ['Tanque de Azoto Líquido', 'AL-01', -196.0, 'processada', 'Sala de Frio 2'],
            ['Ultra-Freezer -80°C C (COREBIOM)', 'UF-03', -80.1, 'processada', 'Sala de Frio 2'],
        ];
        foreach ($freezersData as $fData) {
            $freezer = Freezer::create([
                'name' => $fData[0], 'code' => $fData[1], 'temperature' => $fData[2],
                'type' => $fData[3], 'location' => $fData[4], 'is_active' => true,
            ]);
            for ($i = 1; $i <= rand(2, 4); $i++) {
                $cacifo = Container::create(['freezer_id' => $freezer->id, 'name' => 'Cacifo '.chr(64 + $i), 'category' => 'cacifo']);
                for ($j = 1; $j <= rand(2, 5); $j++) {
                    Container::create(['freezer_id' => $freezer->id, 'parent_id' => $cacifo->id, 'name' => "Gaveta $j", 'category' => 'gaveta']);
                }
            }
        }
        $gavetas = Container::where('category', 'gaveta')->pluck('id')->toArray();

        // ── 3. AMOSTRAS (fauna real de Moçambique) ────────────────────────────
        Sample::truncate();
        // [nome científico, classe, nome comum]
        $especies = [
            ['Panthera leo', 'Mammalia', 'Leão'],
            ['Panthera pardus', 'Mammalia', 'Leopardo'],
            ['Acinonyx jubatus', 'Mammalia', 'Chita'],
            ['Loxodonta africana', 'Mammalia', 'Elefante-africano'],
            ['Syncerus caffer', 'Mammalia', 'Búfalo-africano'],
            ['Hippopotamus amphibius', 'Mammalia', 'Hipopótamo'],
            ['Diceros bicornis', 'Mammalia', 'Rinoceronte-negro'],
            ['Giraffa giraffa', 'Mammalia', 'Girafa-do-sul'],
            ['Equus quagga', 'Mammalia', 'Zebra-das-planícies'],
            ['Connochaetes taurinus', 'Mammalia', 'Gnu-azul'],
            ['Tragelaphus strepsiceros', 'Mammalia', 'Cudo-maior'],
            ['Aepyceros melampus', 'Mammalia', 'Impala'],
            ['Hippotragus niger', 'Mammalia', 'Palanca-negra'],
            ['Kobus ellipsiprymnus', 'Mammalia', 'Inhacoso'],
            ['Crocuta crocuta', 'Mammalia', 'Hiena-malhada'],
            ['Lycaon pictus', 'Mammalia', 'Mabeco'],
            ['Papio ursinus', 'Mammalia', 'Babuíno-chacma'],
            ['Chlorocebus pygerythrus', 'Mammalia', 'Macaco-vervet'],
            ['Dugong dugon', 'Mammalia', 'Dugongo'],
            ['Orycteropus afer', 'Mammalia', 'Porco-formigueiro'],
            ['Crocodylus niloticus', 'Reptilia', 'Crocodilo-do-Nilo'],
            ['Python natalensis', 'Reptilia', 'Píton-da-rocha'],
            ['Dendroaspis polylepis', 'Reptilia', 'Mamba-negra'],
            ['Naja mossambica', 'Reptilia', 'Cobra-cuspideira-de-Moçambique'],
            ['Bitis arietans', 'Reptilia', 'Víbora-bufadora'],
            ['Varanus niloticus', 'Reptilia', 'Varano-do-Nilo'],
            ['Chamaeleo dilepis', 'Reptilia', 'Camaleão-de-abas'],
            ['Kinixys belliana', 'Reptilia', 'Tartaruga-articulada'],
            ['Bucorvus leadbeateri', 'Aves', 'Calau-gigante-do-sul'],
            ['Terathopius ecaudatus', 'Aves', 'Águia-bailarina'],
            ['Balearica regulorum', 'Aves', 'Grou-coroado'],
            ['Haliaeetus vocifer', 'Aves', 'Águia-pesqueira-africana'],
            ['Sagittarius serpentarius', 'Aves', 'Secretário'],
            ['Bubo africanus', 'Aves', 'Bufo-africano'],
            ['Phoenicopterus roseus', 'Aves', 'Flamingo-comum'],
            ['Struthio camelus', 'Aves', 'Avestruz'],
            ['Latimeria chalumnae', 'Actinopterygii', 'Celacanto'],
            ['Oreochromis mossambicus', 'Actinopterygii', 'Tilápia-de-Moçambique'],
            ['Epinephelus marginatus', 'Actinopterygii', 'Garoupa-legítima'],
            ['Carcharhinus leucas', 'Chondrichthyes', 'Tubarão-touro'],
            ['Sphyrna lewini', 'Chondrichthyes', 'Tubarão-martelo-recortado'],
            ['Mobula birostris', 'Chondrichthyes', 'Jamanta-gigante'],
            ['Xenopus laevis', 'Amphibia', 'Rã-de-unhas-africana'],
            ['Sclerophrys gutturalis', 'Amphibia', 'Sapo-guttural'],
            ['Papilio dardanus', 'Insecta', 'Borboleta-andorinha-africana'],
            ['Goliathus goliatus', 'Insecta', 'Escaravelho-golias'],
            ['Macrotermes natalensis', 'Insecta', 'Térmita-de-cupinzeiro'],
            ['Scarabaeus zambesianus', 'Insecta', 'Escaravelho-do-estrume'],
        ];
        $tipos = ['Tecido', 'Sangue', 'Pelo', 'Ecto', 'Fezes', 'Outro'];
        $origens = [
            'Parque Nacional da Gorongosa', 'Reserva Especial do Niassa', 'Parque Nacional do Limpopo',
            'Arquipélago de Bazaruto', 'Parque Nacional das Quirimbas', 'Reserva Especial de Maputo',
            'Parque Nacional de Banhine', 'Reserva Nacional de Marromeu', 'Reserva de Chimanimane',
            'Ilha da Inhaca', 'Monte Mabu', 'Parque Nacional de Mágoè',
        ];
        $providers = [
            'Expedição MHN–UEM', 'Doação Parque Nacional da Gorongosa', 'Recolha Projeto COREBIOM',
            'Colaboração SZN / Sapienza', 'Reserva Especial do Niassa', 'Estação de Biologia Marítima da Inhaca',
        ];
        $total = 72;
        for ($i = 1; $i <= $total; $i++) {
            $sp = $especies[($i - 1) % count($especies)];
            $published = ($i % 7 !== 0); // ~85% públicas
            Sample::create([
                'field_code' => 'FLD-'.date('Y').'-'.str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'lab_code' => 'MHN-S-'.str_pad((string) $i, 5, '0', STR_PAD_LEFT),
                'sample_type' => $tipos[array_rand($tipos)],
                'species' => $sp[0],
                'species_class' => $sp[1],
                'location_detail' => $sp[2],
                'sex' => ['M', 'F', 'I'][rand(0, 2)],
                'age' => ['Adulto', 'Juvenil', 'Cria'][rand(0, 2)],
                'origin' => $origens[array_rand($origens)],
                'provider' => $providers[array_rand($providers)],
                'collected_at' => now()->subDays(rand(20, 1500))->format('Y-m-d'),
                'container_id' => $gavetas[array_rand($gavetas)],
                'status' => ['processada', 'nao_processada', 'emprestada'][rand(0, 2)],
                'evaluation' => ['Bom', 'Regular', 'Mau'][rand(0, 2)],
                'is_published' => $published,
                'user_id' => $adminId,
                'image' => $rimg(),
                'latitude' => round(-11 - (rand(0, 1500) / 100), 5),
                'longitude' => round(30 + (rand(0, 1100) / 100), 5),
                'public_visibility_settings' => [
                    'show_species' => true,
                    'show_origin' => true,
                    'show_date' => rand(0, 1) === 1,
                    'show_coordinates' => rand(0, 1) === 1,
                ],
            ]);
        }

        // ── 4. NOTÍCIAS (8, reais para o museu) ───────────────────────────────
        DB::table('news_inline_images')->truncate();
        News::truncate();
        $noticias = [
            ['Museu de História Natural celebra 113 anos de existência', 'Fundado a 5 de Julho de 1913, o MHN é a mais antiga instituição museológica de Moçambique.', 'O Museu de História Natural de Maputo assinalou mais um aniversário com uma programação dedicada à conservação da biodiversidade nacional.'],
            ['Projeto COREBIOM reforça a conservação da biodiversidade', 'Parceria com a AICS, a Universidade Sapienza de Roma, a Estação Zoológica Anton Dohrn e a WeWorld-GVC.', 'O projeto COREBIOM (Conservation and Renovation for Biodiversity in Mozambique) traz novos equipamentos e capacitação para o Biobanco.'],
            ['Nova expedição de barcoding de peixes no Arquipélago de Bazaruto', 'Investigadores recolheram amostras para o código de barras genético de espécies marinhas.', 'A expedição decorreu em colaboração com a Estação de Biologia Marítima da Inhaca e contribui para o inventário da ictiofauna moçambicana.'],
            ['Biobanco do MHN ultrapassa as 70 amostras genéticas catalogadas', 'O acervo genético cresce com amostras de mamíferos, aves, répteis e peixes.', 'O crescimento do Biobanco fortalece a investigação sobre a diversidade genética da fauna de Moçambique.'],
            ['"Museu vai às Escolas" chega à província de Gaza', 'Programa de educação ambiental leva exposições itinerantes às comunidades.', 'Centenas de alunos participaram nas atividades interativas sobre biodiversidade e conservação.'],
            ['Workshop de taxidermia forma novos técnicos', 'Formação prática em preparação e conservação de espécimes.', 'O workshop abordou todas as etapas, da preparação da pele à montagem final dos espécimes.'],
            ['Exposição temporária sobre invertebrados marinhos', 'Mostra revela a diversidade da vida marinha do litoral moçambicano.', 'A exposição reúne espécimes do acervo do museu e resultados de investigação recente.'],
            ['Estudo sobre populações de búfalo (Syncerus caffer) avança', 'Investigação genética sobre a fauna das reservas do centro do país.', 'O estudo recorre a amostras recolhidas em Marromeu e na Gorongosa para avaliar a diversidade genética.'],
        ];
        foreach ($noticias as $k => $n) {
            $when = now()->subDays(($k + 1) * 9);
            News::create([
                'title' => $n[0], 'subtitle' => $n[1], 'excerpt' => $n[2],
                'date' => $when->format('Y-m-d'),
                'content' => '<p>'.$n[2].'</p><p>O Museu de História Natural, da Universidade Eduardo Mondlane, reafirma o seu compromisso com a investigação, a conservação e a divulgação do património natural de Moçambique. Esta iniciativa insere-se no plano de atividades da instituição para o presente ano.</p>',
                'image' => $img($k),
                'status' => 'published', 'is_published' => true, 'published_at' => $when,
            ]);
        }

        // ── 5. ARTIGOS CIENTÍFICOS (6) ────────────────────────────────────────
        Article::truncate();
        $artigos = [
            ['DNA barcoding de peixes de água doce de Moçambique', 'Tovela, E. H., Guissamulo, A. T., Bento, C. M.', 2025, 'Inventário molecular da ictiofauna de água doce com recurso a códigos de barras de ADN, contribuindo para a identificação de espécies e deteção de diversidade críptica.'],
            ['Diversidade genética de populações de búfalo-africano (Syncerus caffer)', 'Guissamulo, A. T., Mate, B., De Abreu, D. C.', 2024, 'Análise da estrutura genética de populações de búfalo nas reservas do centro de Moçambique e implicações para a gestão e conservação.'],
            ['Inventário de insetos da Reserva de Chimanimane', 'Muatinte, B., Pequenino, C. I.', 2024, 'Levantamento entomológico e barcoding de insetos numa das áreas de maior endemismo de Moçambique.'],
            ['Invertebrados marinhos do litoral de Inhambane', 'Vetina, Á. A., De Abreu, D. C.', 2023, 'Caracterização da diversidade de invertebrados marinhos e o papel do Biobanco na preservação de amostras de referência.'],
            ['Conservação do dugongo (Dugong dugon) no Arquipélago de Bazaruto', 'Guissamulo, A. T., Bento, C. M.', 2023, 'Avaliação do estado de conservação de uma das últimas populações viáveis de dugongo do Índico ocidental.'],
            ['Aves de rapina dos parques nacionais de Moçambique', 'Bento, C. M.', 2022, 'Distribuição e estado de conservação das aves de rapina, com base em observações de campo e espécimes de coleção.'],
        ];
        foreach ($artigos as $k => $a) {
            Article::create([
                'title' => $a[0], 'authors' => $a[1], 'year' => $a[2],
                'description' => $a[3], 'excerpt' => mb_substr($a[3], 0, 140),
                'image' => $img($k + 2),
                'pdf' => $pdfPool[$k % max(1, count($pdfPool))] ?? null,
                'is_public' => true, 'status' => 'public',
                'published_at' => now()->subDays(($k + 1) * 20),
            ]);
        }

        // ── 6. GALERIA (todas as imagens reais) ───────────────────────────────
        Gallery::truncate();
        $albuns = ['Exposições', 'Laboratório e Biobanco', 'Expedições de Campo', 'Educação Ambiental', 'Coleções Científicas'];
        $titulos = ['Sala de exposições', 'Trabalho no laboratório de genética', 'Recolha de amostras no campo', 'Atividade com escolas', 'Espécime da coleção', 'Equipa do museu em expedição', 'Coleção de aves', 'Preparação em taxidermia'];
        foreach ($imgPool as $k => $imgPath) {
            Gallery::create([
                'title' => $titulos[$k % count($titulos)],
                'album_title' => $albuns[$k % count($albuns)],
                'image' => $imgPath,
                'visibility' => 'public',
                'order' => $k + 1,
            ]);
        }

        // ── 7. TERMOS / EMPRÉSTIMOS / DOAÇÕES ─────────────────────────────────
        ContractTerm::truncate();
        $termos = [
            'Termo de Cedência de Amostras para Investigação',
            'Acordo de Cooperação Científica MHN–UEM',
            'Protocolo de Empréstimo de Espécimes',
            'Termo de Responsabilidade — Coleções Científicas',
        ];
        foreach ($termos as $t) {
            ContractTerm::create(['title' => $t, 'content' => 'Documento institucional que regula '.mb_strtolower($t).', em conformidade com as normas do Museu de História Natural.', 'is_active' => true, 'created_by' => $adminId]);
        }

        Loan::truncate();
        DB::table('loan_sample')->truncate();
        $emprestimos = [
            ['Empréstimo — Universidade Eduardo Mondlane', 'Faculdade de Ciências, UEM', 'Prof. Almeida Guissamulo', 'guissamulo@uem.mz'],
            ['Empréstimo — Universidade Sapienza de Roma', 'Sapienza Università di Roma', 'Prof.ª Daniela De Abreu', 'daniela.abreu@uniroma1.it'],
            ['Empréstimo — Parque Nacional da Gorongosa', 'Gorongosa Restoration Project', 'Dr. Carlos Bento', 'cbento@gorongosa.net'],
            ['Empréstimo — Estação Zoológica Anton Dohrn', 'Stazione Zoologica Anton Dohrn', 'Dr. Álvaro Vetina', 'vetina@szn.it'],
            ['Empréstimo — Reserva do Niassa', 'WCS Moçambique', 'Dra. Érica Tovela', 'etovela@wcs.org'],
        ];
        foreach ($emprestimos as $e) {
            $loan = Loan::create([
                'title' => $e[0], 'borrowed_to' => $e[1], 'loan_date' => now()->subMonths(rand(1, 8))->format('Y-m-d'),
                'due_date' => now()->addMonths(rand(2, 8))->format('Y-m-d'),
                'contact_name' => $e[2], 'contact_email' => $e[3],
                'is_active' => true, 'created_by' => $adminId, 'updated_by' => $adminId,
            ]);
            $loan->samples()->sync(Sample::inRandomOrder()->limit(3)->pluck('id')->unique()->values());
        }

        Donation::truncate();
        $doacoes = [
            ['Parque Nacional da Gorongosa', 'Dra. Maria Joana', 'maria.joana@gorongosa.net'],
            ['Museu Nacional de Etnologia de Nampula', 'Dr. José Machava', 'jmachava@cultura.gov.mz'],
            ['Escola Secundária da Polana', 'Prof. António Sitoe', 'secretaria@espolana.edu.mz'],
        ];
        foreach ($doacoes as $d) {
            Donation::create([
                'donated_to' => $d[0], 'donation_date' => now()->subMonths(rand(1, 12))->format('Y-m-d'),
                'description' => 'Doação de amostras e espécimes excedentes para fins educativos e de sensibilização.',
                'contact_name' => $d[1], 'contact_email' => $d[2],
                'created_by' => $adminId, 'updated_by' => $adminId,
            ]);
        }

        // ── 8. PROBLEMAS REPORTADOS (poucos) ──────────────────────────────────
        ProblemReport::truncate();
        $probs = [
            ['Equipamento', 'O microscópio estereoscópico Leica necessita de calibração e limpeza das lentes.'],
            ['Infraestrutura', 'Oscilações de temperatura detetadas na Sala de Frio 2 durante a noite.'],
            ['Software', 'Lentidão no carregamento da listagem de amostras com muitos filtros aplicados.'],
            ['Equipamento', 'Banho-maria digital aguarda peças de substituição da resistência.'],
        ];
        foreach ($probs as $p) {
            $eq = Equipment::inRandomOrder()->first();
            ProblemReport::create([
                'type' => $p[0], 'description' => $p[1], 'status' => ['open', 'resolved'][rand(0, 1)],
                'reported_by' => $adminId, 'metadata' => ['equipment_id' => $eq?->id],
            ]);
        }

        // ── 9. PEDIDOS DE CONTACTO (caixa de entrada do website) ──────────────
        try {
            DB::table('contact_requests')->truncate();
            $contactos = [
                ['Joana Mabunda', 'joana.mabunda@gmail.com', 'Pedido de visita guiada', 'visita_guiada', 'Gostaria de agendar uma visita guiada para uma turma do 10.º ano.'],
                ['Carlos Nhampossa', 'carlos.n@empresa.co.mz', 'Aluguer do auditório', 'evento', 'Pretendo reservar o auditório para uma conferência académica em Setembro.'],
                ['Dr.ª Ana Lopes', 'ana.lopes@uem.mz', 'Acesso a amostras', 'investigacao', 'Solicito informação sobre o acesso a amostras genéticas de peixes para investigação.'],
                ['Pedro Sitoe', 'pedro.sitoe@escola.edu.mz', 'Museu vai às Escolas', 'educacao', 'A nossa escola gostaria de receber o programa Museu vai às Escolas.'],
            ];
            foreach ($contactos as $c) {
                DB::table('contact_requests')->insert([
                    'name' => $c[0], 'email' => $c[1], 'subject' => $c[2], 'type' => $c[3],
                    'message' => $c[4], 'status' => 'new', 'created_at' => now()->subDays(rand(1, 25)), 'updated_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            // tabela pode ter colunas diferentes — ignorar sem falhar o seed
        }

        Schema::enableForeignKeyConstraints();
    }

    /** Lista ficheiros de um diretório que casam com um padrão, com prefixo. */
    private function files(string $dir, string $pattern, string $prefix): array
    {
        if (!is_dir($dir)) { return []; }
        $out = [];
        foreach (scandir($dir) as $f) {
            if ($f[0] === '.' ) { continue; }
            if (preg_match($pattern, $f)) { $out[] = $prefix.$f; }
        }
        sort($out);
        return $out;
    }
}
