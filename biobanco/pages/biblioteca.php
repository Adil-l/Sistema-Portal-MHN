<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Biblioteca" class="w-full h-full object-cover">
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
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Biblioteca</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Acesso ao conhecimento e à informação em ciências naturais, para educação, pesquisa e lazer.</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full"><path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/></svg>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4">
    <div class="max-w-5xl mx-auto">
      <div class="reveal mb-10 border-l-2 border-gold pl-6">
        <h2 class="font-display text-2xl font-bold text-green-dark mb-3">A Biblioteca do Museu</h2>
        <p class="text-muted-foreground leading-relaxed">A Biblioteca abriga uma coleção de recursos informativos — livros, periódicos, documentos, entre outros — com o objetivo de fornecer recursos para fins educacionais, informativos, de pesquisa e de lazer. A sua principal função é facilitar o acesso ao conhecimento e à informação, através de um conjunto de serviços técnicos e de apoio aos utilizadores.</p>
      </div>

      <div class="reveal text-center mb-8">
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Serviços</span>
        <h2 class="font-display text-2xl font-bold text-green-dark mt-2">Serviços oferecidos</h2>
      </div>
      <div class="reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php
          $servicos = [
            ['list-checks', 'Catalogação'],
            ['folder-tree', 'Classificação de material bibliográfico'],
            ['book-open', 'Consulta ao acervo'],
            ['book-up', 'Empréstimos especiais'],
            ['tags', 'Indexação'],
            ['search', 'Orientações de pesquisa'],
            ['database', 'Consulta à base de dados'],
            ['users', 'Visitas orientadas'],
          ];
          foreach ($servicos as [$icon, $titulo]):
        ?>
        <div class="bg-white rounded-xl shadow-sm border border-border p-5 flex items-center gap-3 card-hover">
          <div class="w-11 h-11 rounded-full bg-gold/10 flex items-center justify-center shrink-0">
            <i data-lucide="<?= $icon ?>" class="w-5 h-5 text-gold"></i>
          </div>
          <h3 class="font-semibold text-green-dark text-sm"><?= htmlspecialchars($titulo) ?></h3>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="reveal text-center mt-10">
        <a href="#" data-page="contato" class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white font-semibold rounded-lg hover:bg-green-mid transition-colors">
          <i data-lucide="calendar-check" class="w-5 h-5"></i> Agendar consulta
        </a>
      </div>
    </div>
  </div>
</section>
