<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\News;
use App\Models\Sample;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class WebsiteDemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $publicDisk = Storage::disk('public');
        $publicDisk->makeDirectory('news');
        $publicDisk->makeDirectory('gallery');
        $publicDisk->makeDirectory('articles');
        $publicDisk->makeDirectory('samples');

        $newsImage = $this->copyPortalAsset('BioBanco.jpg', 'news/demo-biobanco-museu.jpg');
        $galleryImageA = $this->copyPortalAsset('museu.png', 'gallery/demo-museu-fachada.png');
        $galleryImageB = $this->copyPortalAsset('BioBanco.jpg', 'gallery/demo-laboratorio-biobanco.jpg');
        $sampleImage = $this->copyPortalAsset('logo.png', 'samples/demo-amostra-leao.png');
        $articlePdf = $this->ensureDemoPdf('articles/demo-catalogo-biobanco.pdf');

        News::updateOrCreate(
            ['title' => 'Biobanco reforça catálogo público de biodiversidade'],
            [
                'date' => now()->toDateString(),
                'image' => $newsImage,
                'content' => 'O Biobanco do Museu Nacional de História Natural reforçou o catálogo público com novas informações institucionais, imagens de apoio e conteúdos editoriais para facilitar a consulta por investigadores, estudantes e parceiros.',
                'is_published' => true,
            ]
        );

        Gallery::updateOrCreate(
            ['title' => 'Laboratório do Biobanco'],
            [
                'image' => $galleryImageB,
                'visibility' => 'public',
                'order' => 1,
            ]
        );

        Gallery::updateOrCreate(
            ['title' => 'Museu Nacional de História Natural'],
            [
                'image' => $galleryImageA,
                'visibility' => 'public',
                'order' => 2,
            ]
        );

        $articlePayload = [
            'authors' => 'Equipa Biobanco MHN',
            'year' => (int) now()->format('Y'),
            'pdf' => $articlePdf,
            'is_public' => true,
        ];

        if (Schema::hasColumn('articles', 'description')) {
            $articlePayload['description'] = 'Documento demonstrativo usado para validar a comunicação entre o painel administrativo, o armazenamento de ficheiros e o portal público do Biobanco.';
        }

        Article::updateOrCreate(
            ['title' => 'Catálogo público demonstrativo do Biobanco MHN'],
            $articlePayload
        );

        $userId = User::query()->value('id');
        if ($userId) {
            $samplePayload = [
                'field_code' => 'WEB-DEMO-001',
                'sample_type' => 'Tecido',
                'species' => 'Panthera leo',
                'sex' => 'M',
                'age' => 'Adulto',
                'origin' => 'Maputo',
                'provider' => 'Portal Website Demo',
                'collected_at' => now()->toDateString(),
                'container_id' => null,
                'status' => 'nao_processada',
                'user_id' => $userId,
                'is_published' => true,
                'image' => $sampleImage,
            ];

            if (Schema::hasColumn('samples', 'sample_type_other')) {
                $samplePayload['sample_type_other'] = null;
            }

            if (Schema::hasColumn('samples', 'location_detail')) {
                $samplePayload['location_detail'] = 'Expositor público do portal';
            }

            Sample::updateOrCreate(
                ['lab_code' => 'LAB-WEB-DEMO-001'],
                $samplePayload
            );
        }
    }

    private function copyPortalAsset(string $sourceFile, string $targetRelativePath): ?string
    {
        $sourcePath = base_path('../biobanco/' . $sourceFile);

        if (!File::exists($sourcePath)) {
            return null;
        }

        Storage::disk('public')->put($targetRelativePath, File::get($sourcePath));

        return $targetRelativePath;
    }

    private function ensureDemoPdf(string $targetRelativePath): string
    {
        $disk = Storage::disk('public');

        if (!$disk->exists($targetRelativePath)) {
            $pdf = <<<'PDF'
%PDF-1.4
1 0 obj
<< /Type /Catalog /Pages 2 0 R >>
endobj
2 0 obj
<< /Type /Pages /Kids [3 0 R] /Count 1 >>
endobj
3 0 obj
<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>
endobj
4 0 obj
<< /Length 121 >>
stream
BT
/F1 18 Tf
72 760 Td
(Biobanco MHN - Documento Demonstrativo) Tj
0 -28 Td
/F1 11 Tf
(Este PDF foi gerado para validar o fluxo entre o painel Website e o portal publico.) Tj
ET
endstream
endobj
5 0 obj
<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>
endobj
xref
0 6
0000000000 65535 f 
0000000009 00000 n 
0000000058 00000 n 
0000000115 00000 n 
0000000241 00000 n 
0000000414 00000 n 
trailer
<< /Size 6 /Root 1 0 R >>
startxref
484
%%EOF
PDF;
            $disk->put($targetRelativePath, $pdf);
        }

        return $targetRelativePath;
    }
}
