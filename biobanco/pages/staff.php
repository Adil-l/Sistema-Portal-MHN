<?php
require_once __DIR__ . '/_fotos.php';
$equipa = [
  'Direcção' => [
    ['Lucília Chuquela', 'Directora'],
    ['Daniela De Abreu', 'Directora Adjunta'],
  ],
  'Repartição Administrativa' => [
    ['Raimundo Rosinho Nhabomba', 'Chefe'],
    ['Adolfo Salvador Manjate', ''],
    ['Alzira Samuel Manhique', ''],
    ['Marcela Chelene', ''],
  ],
  'Repartição da Biblioteca' => [
    ['Suzana General', ''],
  ],
  'Secção do Património' => [
    ['Angelina Alberto Mole', ''],
    ['Santos da Silva Almirante', ''],
  ],
  'Ciências Naturais' => [
    ['Almeida Tomás Guissamulo', 'Chefe'],
    ['Alberto Mário Peto', ''],
    ['Boavida Mate', ''],
    ['Carlos Manuel Bento', ''],
    ['Carla Inês Pequenino', ''],
    ['Érica Helena Tovela', ''],
    ['Lourdes Armando Muianga', ''],
    ['Manuel David Manhique', ''],
    ['Euclides da Conceição Afonso', ''],
  ],
  'Secção de Taxidermia' => [
    ['Fernando Arão Guivala', 'Chefe'],
    ['Anselmo Chadreque Bilanhane', ''],
    ['Anacleto João Cossa', ''],
    ['Jorge Oliveira Guiloviça', ''],
  ],
  'Secção de Exposição' => [
    ['Carlos João Gove', 'Chefe'],
    ['Arsénio Gustavo Sevene', ''],
    ['Eugénio Alfredo Cuamba', ''],
    ['Elisabete Jorge Chirinda', ''],
    ['Ermelinda Abílio Nhantumbo', ''],
    ['Natércia José Pene', ''],
  ],
  'Secção da Educação Ambiental' => [
    ['Ana Jacinto Cossa', ''],
    ['Daniel Afonso Marquesse', ''],
    ['Valente Amâncio Pinto', ''],
  ],
  'Secção da Etnografia' => [
    ['Ana Deolinda Sebastião', ''],
  ],
  'Secção de Apoio Geral' => [
    ['Horácio Sozinho', 'Chefe'],
    ['Miguel Milalene Manhique', ''],
    ['Miguel Vasco Sambo', ''],
  ],
  'Secção de Segurança' => [
    ['Alfredo Ângelo Tivane', ''],
    ['Cláudia João Langa', ''],
    ['Felismina Numaio', ''],
    ['Humberto Júlio Agostinho', ''],
    ['Ismael Januário Cassamo', ''],
    ['Rodrigues Januário Cuamba', ''],
    ['Ronaldo Constantino Simango', ''],
  ],
  'Secção de Consultores' => [
    ['Iara Martins Gomes', ''],
    ['Sheila António Nhassengo', ''],
  ],
];

if (!function_exists('staffInitials')) {
  function staffInitials(string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    $first = mb_substr($parts[0] ?? '', 0, 1);
    $last  = count($parts) > 1 ? mb_substr($parts[count($parts) - 1], 0, 1) : '';
    return mb_strtoupper($first . $last);
  }
}
$totalStaff = array_sum(array_map('count', $equipa));
?>
<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Equipa do Museu" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-gradient-to-br from-green-dark/95 via-green-dark/90 to-green-mid/85"></div>
  </div>
  <div class="absolute inset-0 opacity-10" aria-hidden="true">
    <div class="absolute top-10 right-20 w-64 h-64 border border-gold rounded-full"></div>
    <div class="absolute bottom-10 left-10 w-48 h-48 border border-gold rounded-full"></div>
  </div>
  <div class="container mx-auto px-4 relative z-10">
    <div class="max-w-4xl mx-auto text-center">
      <div class="reveal inline-flex items-center gap-2 mb-4">
        <div class="h-px w-8 bg-gold"></div>
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Sobre Nós</span>
        <div class="h-px w-8 bg-gold"></div>
      </div>
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">A Nossa Equipa</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Uma equipa multidisciplinar dedicada à investigação, conservação e divulgação do património natural de Moçambique.</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full"><path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/></svg>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4 max-w-6xl">
    <div class="reveal text-center max-w-2xl mx-auto mb-12">
      <span class="text-sm font-medium tracking-widest uppercase text-gold">Staff</span>
      <h2 class="font-display text-3xl font-bold text-green-dark mt-2">Equipa por Secção</h2>
      <p class="mt-4 text-muted-foreground">O Museu de História Natural conta com <?= $totalStaff ?> colaboradores, organizados nas seguintes secções.</p>
    </div>

    <?php foreach ($equipa as $seccao => $membros): ?>
    <div class="reveal mb-10">
      <h3 class="font-display text-lg font-bold text-green-dark mb-4 flex items-center gap-2.5">
        <span class="h-5 w-1.5 bg-gold rounded-full"></span>
        <?= htmlspecialchars($seccao) ?>
        <span class="text-xs font-normal text-muted-foreground">· <?= count($membros) ?></span>
      </h3>
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
        <?php foreach ($membros as [$nome, $cargo]): ?>
        <div class="bg-white rounded-2xl border border-border p-5 text-center card-hover">
          <div class="w-24 h-24 mx-auto rounded-full overflow-hidden border-2 border-gold/40 bg-beige mb-3">
            <img src="<?= colaboradorFoto($nome) ?>" alt="<?= htmlspecialchars($nome) ?>" class="w-full h-full object-cover" loading="lazy" onerror="this.onerror=null;this.src='colaboradores/Default.png'">
          </div>
          <p class="font-semibold text-green-dark text-sm leading-tight"><?= htmlspecialchars($nome) ?></p>
          <?php if ($cargo !== ''): ?><p class="text-xs text-gold font-semibold mt-1"><?= htmlspecialchars($cargo) ?></p><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
