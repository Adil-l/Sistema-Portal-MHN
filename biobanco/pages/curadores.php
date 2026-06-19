<?php
require_once __DIR__ . '/_fotos.php';
$curadores = [
  ['Almeida Tomás Guissamulo', 'Mamíferos Marinhos e Terrestres', 'paw-print'],
  ['Álvaro Albino Vetina', 'Invertebrados Marinhos', 'shell'],
  ['Bernardo Muatinte', 'Entomologia', 'bug'],
  ['Carlos Manuel Bento', 'Aves', 'bird'],
  ['Daniela Carvalho de Abreu', 'Invertebrados Marinhos', 'shell'],
  ['Érica Elena Tovela', 'Peixes', 'fish'],
];
?>
<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Curadores" class="w-full h-full object-cover">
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
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Curadores</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Responsáveis científicos pela gestão e preservação das coleções do Museu.</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full"><path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/></svg>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4">
    <div class="max-w-4xl mx-auto">
      <div class="reveal mb-12 border-l-2 border-gold pl-6">
        <p class="text-muted-foreground leading-relaxed">
          Curadores são profissionais especializados e responsáveis pela gestão e preservação das coleções de um Museu.
          Desempenham um papel crucial na organização, pesquisa, interpretação e exibição de objectos, obras de arte,
          artefactos e outras peças que compõem o acervo do Museu. O Museu de História Natural tem <strong class="text-green-dark">seis (6) curadores</strong>.
        </p>
      </div>

      <div class="reveal grid grid-cols-2 sm:grid-cols-3 gap-6">
        <?php foreach ($curadores as [$nome, $area, $icon]): ?>
        <div class="bg-white rounded-2xl border border-border p-6 text-center card-hover">
          <div class="w-28 h-28 mx-auto rounded-full overflow-hidden border-2 border-gold/40 bg-beige mb-4">
            <img src="<?= colaboradorFoto($nome) ?>" alt="<?= htmlspecialchars($nome) ?>" class="w-full h-full object-cover" loading="lazy" onerror="this.onerror=null;this.src='colaboradores/Default.png'">
          </div>
          <h3 class="font-display text-base font-semibold text-green-dark leading-tight"><?= htmlspecialchars($nome) ?></h3>
          <p class="inline-flex items-center gap-1.5 text-[11px] uppercase tracking-widest text-gold font-bold mt-2"><i data-lucide="<?= $icon ?>" class="w-3.5 h-3.5"></i> <?= htmlspecialchars($area) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
