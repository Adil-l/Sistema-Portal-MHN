<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Visitas Guiadas" class="w-full h-full object-cover">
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
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Visitas Guiadas</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Descubra o encanto do nosso museu: uma experiência memorável pela história e pela natureza de Moçambique.</p>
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
        <p>Uma das principais atividades que realizamos no âmbito da educação ambiental são as visitas guiadas. Embarque numa jornada emocionante pela riqueza da história e da natureza no Museu de História Natural de Maputo! Seja apaixonado pela natureza, entusiasta da história ou simplesmente curioso em aprender algo novo, as nossas visitas guiadas oferecem uma oportunidade única para mergulhar nas maravilhas do nosso património cultural e natural.</p>
        <p>Os nossos guias especializados, apaixonados pela história e pela natureza de Moçambique, acompanham-no numa viagem fascinante, partilhando histórias que dão vida às exposições e artefactos que encontrará ao longo do caminho. De descobertas surpreendentes a narrativas envolventes, cada visita guiada é uma experiência enriquecedora e educativa para todas as idades.</p>
        <p>Ao longo do percurso, terá a oportunidade de explorar as exposições permanentes e temporárias, numa viagem pela biodiversidade moçambicana, contemplando o espaço natural em que os animais vivem e como interagem uns com os outros.</p>
      </div>

      <div class="reveal grid grid-cols-1 md:grid-cols-3 gap-6">
        <?php
          $itens = [
            ['compass', 'Percursos Orientados', 'Roteiros pelas exposições permanentes e temporárias.'],
            ['users', 'Para Todas as Idades', 'Experiência educativa adaptada a cada público.'],
            ['calendar-check', 'Marcação', 'Mediante agendamento prévio.'],
          ];
          foreach ($itens as [$icon, $titulo, $desc]):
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

      <div class="reveal text-center mt-10">
        <a href="#" data-page="contato" class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white font-semibold rounded-lg hover:bg-green-mid transition-colors">
          <i data-lucide="calendar-check" class="w-5 h-5"></i> Marcar visita
        </a>
      </div>
    </div>
  </div>
</section>
