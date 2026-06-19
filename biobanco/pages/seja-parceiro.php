<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="museu.png" alt="Seja Parceiro" class="w-full h-full object-cover">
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
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Seja Parceiro</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Junte-se a nós na promoção da ciência, da educação e da preservação ambiental.</p>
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
        <h2 class="font-display text-2xl font-bold text-green-dark mb-3">Como tornar-se parceiro do MHN?</h2>
        <p class="text-muted-foreground leading-relaxed">O Museu de História Natural de Maputo convida instituições, empresas e cidadãos a tornarem-se parceiros na promoção da ciência, da educação e da preservação ambiental. Ser parceiro do museu é contribuir diretamente para o fortalecimento da investigação científica, o enriquecimento cultural e o desenvolvimento de atividades educativas que inspiram gerações.</p>
      </div>

      <div class="reveal text-center mb-8">
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Formas de parceria</span>
        <h2 class="font-display text-2xl font-bold text-green-dark mt-2">As parcerias podem assumir diversas formas</h2>
      </div>
      <div class="reveal grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php
          $tipos = [
            ['graduation-cap', 'Institucionais e Académicas', 'Cooperação com universidades, escolas e centros de pesquisa para a realização de projetos científicos, estágios, oficinas e exposições educativas.'],
            ['briefcase', 'Empresariais', 'Apoio financeiro, logístico ou material a iniciativas do Museu, com reconhecimento público e associação à responsabilidade social e cultural.'],
            ['target', 'Projetos Específicos', 'Financiamento de ações de conservação, digitalização de acervos, modernização de espaços e programas educativos.'],
            ['hand-heart', 'Voluntariado e Colaboração Individual', 'Participação direta nas atividades do Museu, contribuindo com tempo, conhecimento ou habilidades técnicas.'],
            ['users', 'Amigos do Museu', 'Grupo de apoiadores que contribuem regularmente e têm acesso a eventos especiais, visitas exclusivas e informação privilegiada sobre as atividades do Museu.'],
          ];
          foreach ($tipos as [$icon, $titulo, $desc]):
        ?>
        <div class="bg-white rounded-2xl shadow-md border border-border p-6 flex items-start gap-4 card-hover">
          <div class="w-12 h-12 rounded-full bg-green-dark flex items-center justify-center shrink-0">
            <i data-lucide="<?= $icon ?>" class="w-6 h-6 text-gold"></i>
          </div>
          <div>
            <h3 class="font-display text-lg font-semibold text-green-dark mb-1"><?= htmlspecialchars($titulo) ?></h3>
            <p class="text-muted-foreground text-sm"><?= htmlspecialchars($desc) ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="reveal max-w-3xl mx-auto bg-green-dark rounded-2xl p-8 md:p-10 text-center mt-12">
        <p class="text-white/85 mb-2">Ao tornar-se parceiro, passa a fazer parte de uma rede de pessoas e instituições comprometidas com a valorização do património natural e científico.</p>
        <p class="text-white/70 text-sm mb-6">Para saber mais ou iniciar uma parceria, entre em contacto com a direção do Museu de História Natural através dos canais oficiais.</p>
        <a href="#" data-page="contato" class="inline-flex items-center gap-2 px-6 py-3 bg-gold text-green-dark font-semibold rounded-lg hover:bg-white transition-colors">
          <i data-lucide="mail" class="w-5 h-5"></i> Contactar a direção
        </a>
      </div>
    </div>
  </div>
</section>
