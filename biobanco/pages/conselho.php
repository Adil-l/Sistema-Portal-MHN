<?php
require_once __DIR__ . '/_fotos.php';
$conselho = [
  ['Lucília Chuquela', 'Diretora'],
  ['Daniela De Abreu', 'Diretora Adjunta'],
  ['Carlos João Gove', ''],
  ['Fernando Arão Guivala', ''],
  ['Raimundo Rosinho Nhabomba', ''],
  ['Horácio Sozinho', ''],
  ['Marcela Chelene', ''],
];

if (!function_exists('staffInitials')) {
  function staffInitials(string $name): string {
    $parts = preg_split('/\s+/', trim($name));
    $first = mb_substr($parts[0] ?? '', 0, 1);
    $last  = count($parts) > 1 ? mb_substr($parts[count($parts) - 1], 0, 1) : '';
    return mb_strtoupper($first . $last);
  }
}
?>
<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Conselho do Museu" class="w-full h-full object-cover">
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
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Conselho do Museu</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">O órgão que orienta a gestão e as prioridades do Museu de História Natural.</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full"><path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/></svg>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4">
    <div class="max-w-4xl mx-auto">
      <div class="reveal text-center mb-10">
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Composição</span>
        <h2 class="font-display text-3xl font-bold text-green-dark mt-2">Membros do Conselho</h2>
      </div>
      <div class="reveal grid grid-cols-2 sm:grid-cols-3 gap-6">
        <?php foreach ($conselho as [$nome, $cargo]): ?>
        <div class="bg-white rounded-2xl border border-border p-6 text-center card-hover">
          <div class="w-28 h-28 mx-auto rounded-full overflow-hidden border-2 border-gold/40 bg-beige mb-4">
            <img src="<?= colaboradorFoto($nome) ?>" alt="<?= htmlspecialchars($nome) ?>" class="w-full h-full object-cover" loading="lazy" onerror="this.onerror=null;this.src='colaboradores/Default.png'">
          </div>
          <h3 class="font-display text-base font-semibold text-green-dark leading-tight"><?= htmlspecialchars($nome) ?></h3>
          <?php if ($cargo !== ''): ?><p class="text-xs text-gold font-semibold mt-1.5"><?= htmlspecialchars($cargo) ?></p><?php else: ?><p class="text-xs text-muted-foreground mt-1.5">Membro</p><?php endif; ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
