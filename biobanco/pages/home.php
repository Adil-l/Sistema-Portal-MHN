<?php
require_once __DIR__ . '/../config/db.php';

$payload = apiGetJson('/portal/home');
$data = is_array($payload['data'] ?? null) ? $payload['data'] : [];
$stats = $data['stats'] ?? [];
$latestNews = $data['latest_news'] ?? [];
$latestSamples = $data['latest_samples'] ?? [];

$totalNewsPublished = (int) ($stats['published_news'] ?? count($latestNews));
$articleCount = (int) ($stats['published_articles'] ?? 0);
$samplesCount = (int) ($stats['published_samples'] ?? 0);
$speciesCount = (int) ($stats['species_cataloged'] ?? 0);
$freezersCount = (int) ($stats['active_freezers'] ?? 0);
$equipCount = (int) ($stats['active_equipment'] ?? 0);

$fallbackNews = imagePlaceholderUrl();
$fallbackSample = imagePlaceholderUrl();
?>

<section id="inicio" class="relative min-h-screen flex items-center pt-16 overflow-hidden">
  <div class="absolute inset-0">
    <img src="BioBanco.jpg" alt="Laboratório do Biobanco" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= e(imagePlaceholderUrl()) ?>'">
    <div class="absolute inset-0 hero-gradient"></div>
  </div>
  <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
    <div class="particle" style="left:10%;animation-delay:0s"></div>
    <div class="particle" style="left:30%;animation-delay:2s"></div>
    <div class="particle" style="left:50%;animation-delay:4s"></div>
    <div class="particle" style="left:70%;animation-delay:1s"></div>
    <div class="particle" style="left:90%;animation-delay:3s"></div>
  </div>
  <div class="container relative mx-auto px-4 py-20 lg:py-32">
    <div class="max-w-3xl">
      <div class="reveal flex items-center gap-2 mb-6">
        <div class="h-px w-12 bg-gold"></div>
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Moçambique</span>
      </div>
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight mb-6">
        Biobanco do Museu Nacional de História Natural de Moçambique
      </h1>
      <p class="reveal delay-2 text-lg md:text-xl text-white/80 mb-10 max-w-2xl leading-relaxed">
        Preservando amostras biológicas para pesquisa científica, conservação da biodiversidade e comunicação pública com dados ligados ao sistema editorial.
      </p>
      <div class="reveal delay-3 flex flex-wrap gap-4 md:gap-6">
        <div class="flex items-center gap-3 glass rounded-lg px-4 py-3 border border-white/10">
          <i data-lucide="flask-conical" class="h-5 w-5 text-gold"></i>
          <span class="text-sm font-medium text-white">Amostras Biológicas</span>
        </div>
        <div class="flex items-center gap-3 glass rounded-lg px-4 py-3 border border-white/10">
          <i data-lucide="newspaper" class="h-5 w-5 text-gold"></i>
          <span class="text-sm font-medium text-white">Portal Editorial</span>
        </div>
        <div class="flex items-center gap-3 glass rounded-lg px-4 py-3 border border-white/10">
          <i data-lucide="library" class="h-5 w-5 text-gold"></i>
          <span class="text-sm font-medium text-white">Biblioteca Científica</span>
        </div>
      </div>
    </div>
  </div>
  <div class="wave-bottom">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full" preserveAspectRatio="none">
      <path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(0, 0%, 100%)"/>
    </svg>
  </div>
</section>

<section class="py-20 lg:py-28 bg-white">
  <div class="container mx-auto px-4">
    <div class="reveal text-center mb-16">
      <span class="text-sm font-medium tracking-widest uppercase text-gold">Atualizações</span>
      <h2 class="font-display text-3xl md:text-4xl font-bold text-green-dark mt-2">Portal Editorial</h2>
      <p class="mt-4 text-muted-foreground max-w-2xl mx-auto">As notícias agora chegam da mesma base editorial do painel, com resumo, tempo de leitura e destaque visual mais consistente.</p>
    </div>

    <?php if (empty($latestNews)): ?>
    <p class="text-center text-muted-foreground py-10">Nenhuma notícia publicada de momento.</p>
    <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 max-w-7xl mx-auto">
      <?php foreach ($latestNews as $i => $news):
        $imgSrc = $news['image_url'] ?? $fallbackNews;
        $title = $news['title'] ?? 'Sem título';
        $subtitle = $news['subtitle'] ?? '';
        $excerpt = $news['excerpt'] ?? truncate((string) ($news['content'] ?? ''), 160);
        $reading = max(1, (int) ($news['reading_time'] ?? 1));
        $dateValue = $news['published_at'] ?? $news['date'] ?? '';
      ?>
      <article class="reveal delay-<?= min($i + 1, 4) ?> card-hover bg-beige rounded-2xl overflow-hidden shadow-lg border border-border flex h-full flex-col">
        <div class="aspect-[16/10] overflow-hidden relative">
          <img src="<?= e($imgSrc) ?>" alt="<?= e($title) ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" onerror="this.onerror=null;this.src='<?= e($fallbackNews) ?>'">
          <div class="absolute top-4 left-4 inline-flex items-center gap-2 rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold text-green-dark shadow-sm">
            <i data-lucide="clock-3" class="w-3.5 h-3.5 text-gold"></i>
            <?= $reading ?> min de leitura
          </div>
        </div>
        <div class="p-6 flex-1 flex flex-col">
          <div class="flex flex-wrap items-center gap-3 text-xs text-green-mid mb-3 uppercase tracking-[0.16em] font-semibold">
            <span class="inline-flex items-center gap-1"><i data-lucide="calendar" class="w-4 h-4"></i><?= e(formatDatePT((string) $dateValue)) ?></span>
            <span class="inline-flex items-center gap-1"><i data-lucide="sparkles" class="w-4 h-4"></i>Portal do Biobanco</span>
          </div>
          <h3 class="font-display text-xl font-semibold text-green-dark mb-3 leading-tight news-card-title-clamp"><?= e($title) ?></h3>
          <?php if ($subtitle): ?>
          <p class="text-sm font-medium text-gold mb-3"><?= e($subtitle) ?></p>
          <?php endif; ?>
          <p class="news-card-summary news-card-summary-clamp text-sm mb-6"><?= e($excerpt) ?></p>
          <div class="mt-auto flex items-center justify-between gap-3">
            <span class="text-xs text-muted-foreground"><?= $reading ?> min de leitura</span>
            <a href="#" data-page="noticia_detail" data-id="<?= (int) ($news['id'] ?? 0) ?>" class="inline-flex items-center gap-2 text-gold text-sm font-medium hover:gap-3 transition-all">
              Ler notícia <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="reveal text-center mt-12">
      <a href="#" data-page="noticias" class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white font-medium rounded-lg hover:bg-green-mid transition-colors">
        Ver arquivo de notícias
        <i data-lucide="arrow-right" class="w-5 h-5"></i>
      </a>
    </div>
  </div>
</section>

<section class="py-20 lg:py-28 bg-background bg-pattern">
  <div class="container mx-auto px-4">
    <div class="reveal text-center mb-16">
      <span class="text-sm font-medium tracking-widest uppercase text-gold">Em números</span>
      <h2 class="font-display text-3xl md:text-4xl font-bold text-green-dark mt-2">Estatísticas do Biobanco</h2>
      <p class="mt-4 text-muted-foreground max-w-2xl mx-auto">Esta secção agora lê os mesmos indicadores publicados pela API do sistema, evitando divergências entre o portal e o painel.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
      <div class="reveal delay-1 card-hover bg-white rounded-xl p-6 shadow-md border border-border text-center">
        <div class="icon-circle mb-4 mx-auto"><i data-lucide="newspaper" class="h-7 w-7 text-gold"></i></div>
        <div class="font-display text-3xl font-bold text-green-dark mb-1" data-count="<?= $totalNewsPublished ?>">0</div>
        <div class="font-semibold text-foreground mb-1">Notícias Publicadas</div>
        <p class="text-sm text-muted-foreground">Ligadas ao painel editorial</p>
      </div>
      <div class="reveal delay-2 card-hover bg-white rounded-xl p-6 shadow-md border border-border text-center">
        <div class="icon-circle mb-4 mx-auto"><i data-lucide="library" class="h-7 w-7 text-gold"></i></div>
        <div class="font-display text-3xl font-bold text-green-dark mb-1" data-count="<?= $articleCount ?>">0</div>
        <div class="font-semibold text-foreground mb-1">Artigos Públicos</div>
        <p class="text-sm text-muted-foreground">Curadoria vinda do painel</p>
      </div>
      <div class="reveal delay-3 card-hover bg-white rounded-xl p-6 shadow-md border border-border text-center">
        <div class="icon-circle mb-4 mx-auto"><i data-lucide="test-tubes" class="h-7 w-7 text-gold"></i></div>
        <div class="font-display text-3xl font-bold text-green-dark mb-1" data-count="<?= $samplesCount ?>">0</div>
        <div class="font-semibold text-foreground mb-1">Amostras Publicadas</div>
        <p class="text-sm text-muted-foreground">Ligadas à base editorial do portal</p>
      </div>
      <div class="reveal delay-4 card-hover bg-white rounded-xl p-6 shadow-md border border-border text-center">
        <div class="icon-circle mb-4 mx-auto"><i data-lucide="bug" class="h-7 w-7 text-gold"></i></div>
        <div class="font-display text-3xl font-bold text-green-dark mb-1" data-count="<?= $speciesCount ?>">0</div>
        <div class="font-semibold text-foreground mb-1">Espécies Catalogadas</div>
        <p class="text-sm text-muted-foreground">Contagem pública sincronizada</p>
      </div>
      <div class="reveal delay-5 card-hover bg-white rounded-xl p-6 shadow-md border border-border text-center">
        <div class="icon-circle mb-4 mx-auto"><i data-lucide="snowflake" class="h-7 w-7 text-gold"></i></div>
        <div class="font-display text-3xl font-bold text-green-dark mb-1" data-count="<?= $freezersCount ?>">0</div>
        <div class="font-semibold text-foreground mb-1">Freezers Científicos</div>
        <p class="text-sm text-muted-foreground">Infraestrutura activa do sistema</p>
      </div>
      <div class="reveal delay-6 card-hover bg-white rounded-xl p-6 shadow-md border border-border text-center">
        <div class="icon-circle mb-4 mx-auto"><i data-lucide="cpu" class="h-7 w-7 text-gold"></i></div>
        <div class="font-display text-3xl font-bold text-green-dark mb-1" data-count="<?= $equipCount ?>">0</div>
        <div class="font-semibold text-foreground mb-1">Equipamentos Ativos</div>
        <p class="text-sm text-muted-foreground">Indicador partilhado com o painel</p>
      </div>
    </div>
  </div>
</section>

<section class="py-20 lg:py-28 bg-white">
  <div class="container mx-auto px-4">
    <div class="reveal text-center mb-16">
      <span class="text-sm font-medium tracking-widest uppercase text-gold">Biodiversidade</span>
      <h2 class="font-display text-3xl md:text-4xl font-bold text-green-dark mt-2">Amostras em Destaque</h2>
      <p class="mt-4 text-muted-foreground max-w-2xl mx-auto">As amostras públicas em destaque também passam a vir da API do portal, mantendo a home alinhada com o painel de publicação.</p>
    </div>

    <?php if (empty($latestSamples)): ?>
    <p class="text-center text-muted-foreground py-10">Nenhuma amostra publicada de momento.</p>
    <?php else: ?>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php foreach ($latestSamples as $i => $s):
        $sImg = $s['image_url'] ?? $fallbackSample;
      ?>
      <div class="reveal delay-<?= min($i + 1, 4) ?> species-card card-hover bg-white rounded-xl overflow-hidden shadow-lg border border-border">
        <div class="aspect-[4/3] overflow-hidden">
          <img src="<?= e($sImg) ?>" alt="<?= e($s['species'] ?? 'Amostra') ?>" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= e($fallbackSample) ?>'">
        </div>
        <div class="p-6">
          <div class="flex items-start justify-between mb-3 gap-4">
            <div>
              <h3 class="font-display text-xl font-semibold text-green-dark italic"><?= e($s['species'] ?? 'Espécie não indicada') ?></h3>
              <p class="text-sm text-muted-foreground"><?= e($s['lab_code'] ?? '—') ?></p>
            </div>
            <span class="px-3 py-1 bg-gold/10 text-gold text-xs font-medium rounded-full"><?= e($s['sample_type'] ?? '—') ?></span>
          </div>
          <div class="space-y-2 text-sm text-muted-foreground">
            <div class="flex items-center gap-2"><i data-lucide="tag" class="h-4 w-4 text-green-mid shrink-0"></i><span><span class="font-medium text-green-dark">Cod:</span> <?= e($s['field_code'] ?? '—') ?></span></div>
            <div class="flex items-center gap-2"><i data-lucide="calendar" class="h-4 w-4 text-green-mid shrink-0"></i><span><?= e(formatDatePT((string) ($s['collected_at'] ?? ''))) ?></span></div>
            <div class="flex items-center gap-2"><i data-lucide="user" class="h-4 w-4 text-green-mid shrink-0"></i><span><?= e($s['provider'] ?? '—') ?></span></div>
            <div class="flex items-center gap-2"><i data-lucide="map-pin" class="h-4 w-4 text-green-mid shrink-0"></i><span><?= e($s['origin'] ?? '—') ?></span></div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if ($samplesCount > 0): ?>
    <div class="reveal text-center mt-12">
      <a href="#" data-page="amostras" class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white font-medium rounded-lg hover:bg-green-mid transition-colors">
        Ver Todas as Amostras
        <i data-lucide="arrow-right" class="w-5 h-5"></i>
      </a>
    </div>
    <?php endif; ?>
  </div>
</section>
