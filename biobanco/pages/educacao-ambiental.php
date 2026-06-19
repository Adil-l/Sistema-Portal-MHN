<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Educação Ambiental" class="w-full h-full object-cover">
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
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Educação Ambiental</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Inspirar a apreciação e o respeito pelo meio ambiente e pela conservação da biodiversidade.</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full"><path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/></svg>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4">
    <div class="max-w-4xl mx-auto">
      <div class="reveal mb-10 border-l-2 border-gold pl-6 space-y-4 text-muted-foreground leading-relaxed">
        <p class="text-green-dark font-display text-xl font-semibold">Bem-vindo à Janela da Educação Ambiental do Museu de História Natural de Maputo.</p>
        <p>Explorar e compreender o mundo natural ao nosso redor é essencial para preservar e proteger o nosso planeta para as gerações futuras. A nossa missão é inspirar a apreciação e o respeito pelo meio ambiente, promovendo a consciencialização sobre questões ambientais importantes e incentivando ações positivas para a conservação da biodiversidade.</p>
        <p>Da exploração de habitats naturais únicos do nosso país à descoberta das maravilhas da vida selvagem, o sector de Educação Ambiental oferece uma oportunidade emocionante de aprender sobre a interligação entre todos os seres vivos e o papel que desempenhamos na proteção do planeta.</p>
      </div>

      <div class="reveal text-center mb-8">
        <span class="text-sm font-medium tracking-widest uppercase text-gold">O que fazemos</span>
        <h2 class="font-display text-2xl font-bold text-green-dark mt-2">Atividades do sector</h2>
      </div>
      <div class="reveal grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
          $atividades = [
            ['image', 'Exposições Temporárias', 'Mostras sobre temas de biodiversidade e conservação.'],
            ['clapperboard', 'Projeção de Filmes', 'Sessões de cinema com conteúdo ambiental.'],
            ['megaphone', 'Palestras', 'Conversas com especialistas sobre natureza e ciência.'],
            ['presentation', 'Workshops', 'Oficinas práticas e formativas.'],
            ['users', 'Visitas Guiadas', 'Percursos orientados pelas exposições e laboratório.'],
          ];
          foreach ($atividades as [$icon, $titulo, $desc]):
        ?>
        <div class="bg-white rounded-2xl shadow-md border border-border p-6 card-hover">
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

<section class="py-16 bg-white">
  <div class="container mx-auto px-4">
    <div class="max-w-4xl mx-auto">
      <div class="reveal text-center mb-8">
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Programa</span>
        <h2 class="font-display text-3xl font-bold text-green-dark mt-2">Museu vai às Escolas</h2>
      </div>
      <div class="reveal bg-background rounded-2xl p-8 md:p-10 border border-border space-y-4 text-muted-foreground leading-relaxed">
        <p>O Museu de História Natural de Maputo leva a experiência do museu diretamente à sua escola. O programa oferece apresentações interativas, atividades práticas e exposições itinerantes, concebidas para enriquecer o currículo escolar e inspirar os alunos a explorar o mundo natural.</p>
        <p>De palestras sobre biodiversidade a workshops práticos sobre conservação, o objetivo é envolver os alunos numa jornada educativa, promovendo a consciencialização ambiental em todos os níveis de ensino.</p>
        <p>Pode solicitar uma visita do Museu à sua escola enviando uma carta de pedido para o email <a href="mailto:mhn@uem.mz" class="font-semibold text-gold hover:text-green-dark transition-colors">mhn@uem.mz</a>.</p>
      </div>
      <div class="reveal text-center mt-10">
        <a href="#" data-page="contato" class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white font-semibold rounded-lg hover:bg-green-mid transition-colors">
          <i data-lucide="calendar-check" class="w-5 h-5"></i> Agendar uma visita
        </a>
      </div>
    </div>
  </div>
</section>
