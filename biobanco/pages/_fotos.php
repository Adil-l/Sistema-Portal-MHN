<?php
/**
 * Mapeia o nome de um colaborador para o ficheiro da foto em /colaboradores.
 * Quem não tiver foto recebe Default.png.
 */
if (!function_exists('colaboradorFoto')) {
    function colaboradorFoto(string $nome): string {
        $map = [
            'Lucília Chuquela'             => 'Lucilia-Chuquela.png',
            'Daniela De Abreu'            => 'Daniel-Abreu.png',
            'Daniela Carvalho de Abreu'   => 'Daniel-Abreu.png',
            'Raimundo Rosinho Nhabomba'   => 'Raimundo-Nhabomba.png',
            'Adolfo Salvador Manjate'     => 'Adolfo-Manjate.png',
            'Alzira Samuel Manhique'      => 'Alzira-Samuel-Manhique-1024x682-1-e1758026360452.jpg',
            'Marcela Chelene'             => 'Marcela-Chelene.png',
            'Suzana General'              => 'Suzana-General.png',
            'Angelina Alberto Mole'       => 'Angelina-Alberto-Mole-1024x682-2-e1758026912770.jpg',
            'Santos da Silva Almirante'   => 'Santos-Almirante.png',
            'Boavida Mate'                => 'Boavida-Mate.png',
            'Érica Helena Tovela'         => 'Erica-Tovela.png',
            'Érica Elena Tovela'          => 'Erica-Tovela.png',
            'Manuel David Manhique'       => 'Manuel-Manhique.png',
            'Euclides da Conceição Afonso'=> 'Euclides-Afonso.png',
            'Fernando Arão Guivala'       => 'Fernando-Guivala.png',
            'Anselmo Chadreque Bilanhane' => 'Anselmo.png',
            'Jorge Oliveira Guiloviça'    => 'Jorge-Guilovica.png',
            'Carlos João Gove'            => 'Carlos-Gove.png',
            'Arsénio Gustavo Sevene'      => 'Arsenio-Gustavo-Sevene-e1758097904860.png',
            'Elisabete Jorge Chirinda'    => 'Elisabete-Jorge-Chirinda-1024x683-1-e1758028595524.png',
            'Ermelinda Abílio Nhantumbo'  => 'Ermelinda-Nhantumbo.png',
            'Iara Martins Gomes'          => 'Iara-Gomes.png',
            'Sheila António Nhassengo'    => 'Sheila-Nhassengo.png',
        ];
        return 'colaboradores/' . ($map[$nome] ?? 'Default.png');
    }
}
