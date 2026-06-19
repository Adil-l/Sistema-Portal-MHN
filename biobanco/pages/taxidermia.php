<?php
$tabelas = [
  'Mamíferos' => [
    ['Cabeça de Búfalo', '25.000 MT'],
    ['Cabeça de Antílope', '20.000 MT'],
    ['Leão Inteiro', '55.000 MT'],
    ['Leopardo Inteiro', '52.000 MT'],
    ['Coelho Montado Inteiro', '11.000 MT'],
    ['Gato Inteiro', '11.000 MT'],
  ],
  'Peixes' => [
    ['Valeiro — Grande Porte', '20.000 MT'],
    ['Valeiro — Pequeno Porte', '15.000 MT'],
    ['Cabeça de Valeiro — Grande Porte', '12.000 MT'],
    ['Cabeça de Valeiro — Pequeno Porte', '10.000 MT'],
    ['Peixes Pequenos', '6.000 MT'],
    ['Peixe Serra Inteiro — Grande Porte', '25.000 MT'],
    ['Lagosta', '1.800 MT'],
    ['Caranguejo', '1.800 MT'],
  ],
  'Pássaros' => [
    ['Pássaros — Grande Porte', '3.000 MT'],
    ['Pássaros — Pequeno Porte', '2.250 MT'],
  ],
  'Curtimento de Peles' => [
    ['Pele de Zebra', '16.000 MT'],
    ['Pele de Leão', '11.000 MT'],
    ['Pele de Antílope', '6.000 MT'],
    ['Pele de Jibóia', '2.250 MT'],
    ['Pele de Gato Selvagem', '2.250 MT'],
  ],
];
?>
<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Taxidermia" class="w-full h-full object-cover">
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
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Taxidermia</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">A arte e a técnica de preservar animais para exibição e estudo.</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full"><path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/></svg>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4">
    <div class="max-w-5xl mx-auto">
      <div class="reveal mb-10 border-l-2 border-gold pl-6 space-y-4 text-muted-foreground leading-relaxed">
        <p>A taxidermia é a arte ou técnica de preservar animais para exibição ou estudo. O processo consiste em preparar a pele de um animal e montá-la numa forma tridimensional, criando uma apresentação realista.</p>
        <p>Envolve várias etapas: remoção da pele, limpeza e preservação, criação de uma estrutura interna (manequim) que dá forma ao corpo e, finalmente, a montagem da pele sobre essa estrutura. Os olhos são frequentemente substituídos por <strong class="text-green-dark">olhos de vidro</strong> para um aspeto mais natural. É usada em museus para fins educacionais e científicos.</p>
        <p class="text-green-dark font-semibold">Principais atividades: manutenção de espécimes diversos e montagem de animais em taxidermia.</p>
      </div>

      <div class="reveal text-center mb-8">
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Tabela de preços</span>
        <h2 class="font-display text-2xl font-bold text-green-dark mt-2">Montagem e Manutenção de Espécimes</h2>
      </div>

      <div class="reveal grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php foreach ($tabelas as $categoria => $linhas): ?>
        <div class="bg-white rounded-2xl shadow-md border border-border overflow-hidden">
          <div class="flex items-center gap-2 px-5 py-3 bg-uem-green/10 border-b border-border">
            <i data-lucide="tag" class="w-4 h-4 text-gold"></i>
            <h3 class="font-display font-bold text-green-dark"><?= htmlspecialchars($categoria) ?></h3>
          </div>
          <table class="w-full text-sm">
            <tbody>
              <?php foreach ($linhas as [$desig, $preco]): ?>
              <tr class="border-b border-border last:border-0">
                <td class="px-5 py-2.5 text-muted-foreground"><?= htmlspecialchars($desig) ?></td>
                <td class="px-5 py-2.5 text-right font-semibold text-green-dark whitespace-nowrap"><?= htmlspecialchars($preco) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="reveal text-center mt-10">
        <a href="#" data-page="contato" class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white font-semibold rounded-lg hover:bg-green-mid transition-colors">
          <i data-lucide="mail" class="w-5 h-5"></i> Solicitar serviço
        </a>
      </div>
    </div>
  </div>
</section>
