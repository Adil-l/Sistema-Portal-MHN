<?php
$jardim = [
  ['Mesa', '19', '50 MT'],
  ['Cadeira', '79', '25 MT'],
  ['Espaço livre do Jardim', '1', '17.500 MT'],
  ['Espaço livre do Jardim — Funcionários da UEM (−25%)', '1', '13.125 MT'],
];
$sala = [
  ['Até 4 horas', '08h – 16h', 'Sem som', '3.880 MT'],
  ['Até 4 horas', '08h – 16h', 'Com som', '4.793 MT'],
  ['Mais de 4 horas', '08h – 16h', 'Sem som', '6.162 MT'],
  ['Mais de 4 horas', '08h – 16h', 'Com som', '7.532 MT'],
  ['Período nocturno', '16h – 21h', 'Sem som', '3.000 MT / hora'],
  ['Período nocturno', '16h – 21h', 'Com som', '3.424 MT / hora'],
  ['Data show', 'Todo o dia', '—', '3.500 MT'],
];
?>
<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Espaços para Eventos" class="w-full h-full object-cover">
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
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Espaços para Eventos</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Um cenário único no Museu de História Natural de Maputo para celebrações, conferências e eventos corporativos.</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full"><path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/></svg>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4">
    <div class="max-w-5xl mx-auto">
      <div class="reveal mb-10 border-l-2 border-gold pl-6 text-muted-foreground leading-relaxed">
        <p>Seja bem-vindo ao nosso espaço exclusivo dentro do icónico Museu de História Natural de Maputo. Um local ideal para quem procura uma experiência única em eventos e celebrações — de um casamento encantador a uma recepção sofisticada, uma conferência académica ou um evento corporativo — o nosso espaço proporciona o cenário perfeito.</p>
      </div>

      <div class="reveal grid grid-cols-1 sm:grid-cols-2 gap-6 mb-12">
        <?php foreach ([['trees', 'Jardim do Museu'], ['presentation', 'Auditório do Museu']] as [$icon, $nome]): ?>
        <div class="bg-white rounded-2xl shadow-md border border-border p-6 flex items-center gap-4 card-hover">
          <div class="w-14 h-14 rounded-full bg-green-dark flex items-center justify-center shrink-0">
            <i data-lucide="<?= $icon ?>" class="w-7 h-7 text-gold"></i>
          </div>
          <h3 class="font-display text-lg font-semibold text-green-dark"><?= htmlspecialchars($nome) ?></h3>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="reveal bg-white rounded-2xl shadow-md border border-border overflow-hidden mb-8">
        <div class="flex items-center gap-2 px-5 py-3 bg-uem-green/10 border-b border-border">
          <i data-lucide="trees" class="w-4 h-4 text-gold"></i>
          <h3 class="font-display font-bold text-green-dark">Jardim — Mobiliário e Espaço</h3>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm min-w-[460px]">
            <thead>
              <tr class="text-left text-green-dark border-b border-border bg-background/60">
                <th class="px-5 py-2.5 font-semibold">Designação</th>
                <th class="px-5 py-2.5 font-semibold text-center">Qtd. disponível</th>
                <th class="px-5 py-2.5 font-semibold text-right">Preço unitário</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($jardim as [$desig, $qtd, $preco]): ?>
              <tr class="border-b border-border last:border-0">
                <td class="px-5 py-2.5 text-muted-foreground"><?= htmlspecialchars($desig) ?></td>
                <td class="px-5 py-2.5 text-center text-muted-foreground"><?= htmlspecialchars($qtd) ?></td>
                <td class="px-5 py-2.5 text-right font-semibold text-green-dark whitespace-nowrap"><?= htmlspecialchars($preco) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="reveal bg-white rounded-2xl shadow-md border border-border overflow-hidden">
        <div class="flex items-center gap-2 px-5 py-3 bg-uem-green/10 border-b border-border">
          <i data-lucide="presentation" class="w-4 h-4 text-gold"></i>
          <h3 class="font-display font-bold text-green-dark">Sala de Reuniões / Auditório</h3>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm min-w-[560px]">
            <thead>
              <tr class="text-left text-green-dark border-b border-border bg-background/60">
                <th class="px-5 py-2.5 font-semibold">Duração</th>
                <th class="px-5 py-2.5 font-semibold">Horário</th>
                <th class="px-5 py-2.5 font-semibold">Variante</th>
                <th class="px-5 py-2.5 font-semibold text-right">Preço</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($sala as [$dur, $hora, $var, $preco]): ?>
              <tr class="border-b border-border last:border-0">
                <td class="px-5 py-2.5 text-muted-foreground"><?= htmlspecialchars($dur) ?></td>
                <td class="px-5 py-2.5 text-muted-foreground whitespace-nowrap"><?= htmlspecialchars($hora) ?></td>
                <td class="px-5 py-2.5 text-muted-foreground"><?= htmlspecialchars($var) ?></td>
                <td class="px-5 py-2.5 text-right font-semibold text-green-dark whitespace-nowrap"><?= htmlspecialchars($preco) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div class="reveal flex items-start gap-2 mt-6 text-sm text-muted-foreground">
        <i data-lucide="info" class="w-4 h-4 text-gold mt-0.5 shrink-0"></i>
        <p><strong class="text-green-dark">Nota:</strong> o auditório tem capacidade para setenta (70) pessoas. Os serviços adicionais são da responsabilidade do cliente.</p>
      </div>

      <div class="reveal text-center mt-10">
        <a href="#" data-page="contato" class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white font-semibold rounded-lg hover:bg-green-mid transition-colors">
          <i data-lucide="calendar-check" class="w-5 h-5"></i> Reservar espaço
        </a>
      </div>
    </div>
  </div>
</section>
