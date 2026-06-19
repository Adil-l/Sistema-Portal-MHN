<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Serviços" class="w-full h-full object-cover">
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
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Serviços</span>
        <div class="h-px w-8 bg-gold"></div>
      </div>
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Os Nossos Serviços</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">O Biobanco e o Museu disponibilizam serviços de apoio à ciência, educação e comunidade.</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full"><path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/></svg>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4">
    <div class="reveal text-center max-w-2xl mx-auto mb-12">
      <span class="text-sm font-medium tracking-widest uppercase text-gold">Visão Geral</span>
      <h2 class="font-display text-3xl font-bold text-green-dark mt-2">O que oferecemos</h2>
      <p class="mt-4 text-muted-foreground">Conteúdo de exemplo — ajuste os serviços conforme a oferta real.</p>
    </div>

    <div class="reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 max-w-5xl mx-auto">
      <?php
        $servicos = [
          ['sprout', 'Educação Ambiental', 'Programas e visitas pedagógicas sobre biodiversidade.', 'educacao-ambiental'],
          ['users', 'Visitas Guiadas', 'Visitas orientadas às exposições e laboratório.', 'visitas-guiadas'],
          ['flask-conical', 'Apoio à Investigação', 'Acesso a amostras e infraestrutura para investigadores.', 'investigacao'],
          ['library', 'Biblioteca', 'Acervo bibliográfico de apoio às ciências naturais.', 'biblioteca'],
          ['box', 'Coleção Científica', 'Consulta de coleções de referência mediante pedido.', 'amostras'],
          ['scissors', 'Taxidermia', 'Serviços de preparação e conservação de espécimes.', 'taxidermia'],
          ['party-popper', 'Espaços para Eventos', 'Aluguer do jardim e auditório para eventos e celebrações.', 'espacos-eventos'],
        ];
        foreach ($servicos as [$icon, $titulo, $desc, $page]):
      ?>
      <div class="bg-white rounded-2xl shadow-md border border-border p-6 card-hover flex flex-col">
        <div class="w-14 h-14 rounded-full bg-green-dark flex items-center justify-center mb-4">
          <i data-lucide="<?= $icon ?>" class="w-7 h-7 text-gold"></i>
        </div>
        <h3 class="font-display text-lg font-semibold text-green-dark mb-2"><?= htmlspecialchars($titulo) ?></h3>
        <p class="text-muted-foreground text-sm flex-1"><?= htmlspecialchars($desc) ?></p>
        <?php if ($page): ?>
        <a href="#" data-page="<?= $page ?>" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-green-dark hover:text-gold transition-colors">Saber mais <i data-lucide="arrow-right" class="w-4 h-4 text-gold"></i></a>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
