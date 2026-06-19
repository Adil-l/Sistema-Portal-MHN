<?php
$parceiros = [
  [
    'nome' => 'Universidade Eduardo Mondlane (UEM)',
    'logo' => 'parceiros/uem.png'
  ],
  [
    'nome' => 'Agência Italiana de Cooperação para o Desenvolvimento (AICS)',
    'logo' => 'parceiros/aics.png'
  ],
  [
    'nome' => 'Sapienza Università di Roma',
    'logo' => 'parceiros/sapienza.png'
  ],
  [
    'nome' => 'Stazione Zoologica Anton Dohrn (SZN)',
    'logo' => 'parceiros/szn.png'
  ],
  [
    'nome' => 'WeWorld - GVC',
    'logo' => 'parceiros/weworld.png'
  ],
  [
    'nome' => 'RINO',
    'logo' => 'parceiros/rino.png'
  ],
  [
    'nome' => 'COREBIOM',
    'logo' => 'parceiros/corebiom.png'
  ]
];
?>
<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Parceiros" class="w-full h-full object-cover">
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
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Parceiros</span>
        <div class="h-px w-8 bg-gold"></div>
      </div>
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Nossos Parceiros</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Instituições nacionais e internacionais que apoiam a missão do Biobanco.</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full"><path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/></svg>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4">
    <div class="reveal text-center max-w-2xl mx-auto mb-12">
      <span class="text-sm font-medium tracking-widest uppercase text-gold">Rede de Apoio</span>
      <h2 class="font-display text-3xl font-bold text-green-dark mt-2">Quem trabalha connosco</h2>
      <p class="mt-4 text-muted-foreground leading-relaxed">O Museu de História Natural de Maputo trabalha com o apoio financeiro da <strong class="text-green-dark">Agência Italiana de Cooperação para o Desenvolvimento (AICS)</strong> na implementação do projeto <strong class="text-green-dark">COREBIOM</strong> (Conservation and Renovation for Biodiversity in Mozambique), em colaboração com a Universidade Sapienza de Roma, a Estação Zoológica Anton Dohrn e a WeWorld‑GVC.</p>
    </div>

    <div class="reveal grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5 max-w-5xl mx-auto">
      <?php foreach ($parceiros as $parceiro): ?>
      <div class="bg-white rounded-xl shadow-md border border-border p-6 flex flex-col items-center justify-center text-center card-hover aspect-[4/3]">
        <div class="h-20 w-full flex items-center justify-center mb-3">
          <img src="<?= $parceiro['logo'] ?>" alt="<?= htmlspecialchars($parceiro['nome']) ?>" class="max-h-full max-w-full object-contain">
        </div>
        <p class="text-xs font-semibold text-green-dark line-clamp-2"><?= htmlspecialchars($parceiro['nome']) ?></p>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="reveal text-center mt-12">
      <p class="text-muted-foreground mb-4">Quer juntar-se à nossa rede de parceiros?</p>
      <a href="#" data-page="seja-parceiro" class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white font-semibold rounded-lg hover:bg-green-mid transition-colors">
        <i data-lucide="heart-handshake" class="w-5 h-5"></i> Seja Parceiro
      </a>
    </div>
  </div>
</section>
