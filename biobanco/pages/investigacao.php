<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Investigação" class="w-full h-full object-cover">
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
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Investigação</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Atividades, linhas de investigação e laboratórios que sustentam a ciência no Museu.</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full"><path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/></svg>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4">
    <div class="max-w-5xl mx-auto">
      <div class="reveal text-center max-w-2xl mx-auto mb-10">
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Em curso</span>
        <h2 class="font-display text-3xl font-bold text-green-dark mt-2">Atividades de Investigação</h2>
      </div>
      <div class="reveal grid grid-cols-1 sm:grid-cols-2 gap-3 mb-8">
        <?php
          $atividades = [
            'Gestão de coleções científicas',
            'Manutenção e catalogação',
            'Treinamento sobre técnicas de pesquisa',
            'Gestão de equipamento do laboratório',
            'Manipulação e conservação adequada das amostras',
            'Angariação de fundos',
            'Prestação de consultoria',
          ];
          foreach ($atividades as $a):
        ?>
        <div class="bg-white rounded-xl border border-border p-4 flex items-center gap-3 shadow-sm">
          <i data-lucide="check-circle" class="w-5 h-5 text-gold shrink-0"></i>
          <span class="text-sm text-green-dark font-medium"><?= htmlspecialchars($a) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="reveal border-l-2 border-gold pl-6 text-muted-foreground leading-relaxed">
        <p>Na área da genética, o Museu faz a recolha de amostras de peixes e mamíferos para o Biobanco e desenvolve atualmente estudos sobre aves e invertebrados marinhos através de expedições. O Museu recebe ainda amostras de outras instituições — no ano passado recebeu amostras da Reserva de Chimanimane e do Monte Mabu, em colaboração com investigadores que realizam trabalhos em Moçambique.</p>
      </div>
    </div>
  </div>
</section>

<section class="py-16 bg-white">
  <div class="container mx-auto px-4">
    <div class="max-w-5xl mx-auto">
      <div class="reveal text-center max-w-2xl mx-auto mb-10">
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Linhas de Investigação</span>
        <h2 class="font-display text-3xl font-bold text-green-dark mt-2">Áreas de estudo</h2>
        <p class="mt-4 text-muted-foreground">As linhas de investigação orientam o foco dos estudos e projetos desenvolvidos no Museu. Alguns exemplos:</p>
      </div>
      <div class="reveal grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
          $linhas = [
            ['bug', 'Barcoding de Insetos', 'Identificação molecular de insetos por códigos de barras de ADN.'],
            ['fish', 'Barcoding de Peixes', 'Códigos de barras de ADN e distribuição de peixes marinhos e de água doce.'],
            ['footprints', 'Estudo de Búfalos', 'Investigação sobre as populações de búfalos.'],
          ];
          foreach ($linhas as [$icon, $titulo, $desc]):
        ?>
        <div class="bg-background rounded-2xl border border-border p-6 card-hover">
          <div class="w-14 h-14 rounded-full bg-green-dark flex items-center justify-center mb-4">
            <i data-lucide="<?= $icon ?>" class="w-7 h-7 text-gold"></i>
          </div>
          <h3 class="font-display text-lg font-semibold text-green-dark mb-2"><?= htmlspecialchars($titulo) ?></h3>
          <p class="text-muted-foreground text-sm"><?= htmlspecialchars($desc) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4">
    <div class="max-w-5xl mx-auto">
      <div class="reveal text-center max-w-2xl mx-auto mb-10">
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Infraestrutura</span>
        <h2 class="font-display text-3xl font-bold text-green-dark mt-2">Laboratórios</h2>
        <p class="mt-4 text-muted-foreground">Espaços projetados e equipados para experimentos, pesquisas, análises e testes. São ambientes controlados onde a investigação decorre de forma segura e eficiente, sendo a segurança uma consideração primordial.</p>
      </div>
      <div class="reveal grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
          $labs = [
            ['dna', 'Análise Molecular', 'Extração e PCR (insetos, peixes, fezes de búfalo, tubarões e raias) e coordenação de sequenciamento.'],
            ['microscope', 'Equipamento', 'Microscópios, centrífugas e demais equipamento especializado para análise de amostras.'],
            ['shield-check', 'Segurança', 'Procedimentos adequados para a proteção das pessoas e a integridade dos experimentos.'],
          ];
          foreach ($labs as [$icon, $titulo, $desc]):
        ?>
        <div class="bg-white rounded-2xl border border-border p-6 card-hover">
          <div class="w-14 h-14 rounded-full bg-gold/10 flex items-center justify-center mb-4">
            <i data-lucide="<?= $icon ?>" class="w-7 h-7 text-gold"></i>
          </div>
          <h3 class="font-display text-lg font-semibold text-green-dark mb-2"><?= htmlspecialchars($titulo) ?></h3>
          <p class="text-muted-foreground text-sm"><?= htmlspecialchars($desc) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
