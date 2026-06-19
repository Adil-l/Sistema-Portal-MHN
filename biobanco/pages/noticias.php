<?php
require_once __DIR__ . '/../config/db.php';

$response = apiGetJson('/portal/news');
$allNews = is_array($response['data'] ?? null) ? $response['data'] : (is_array($response) && array_is_list($response) ? $response : []);
$fallback = imagePlaceholderUrl();
$latestDate = $allNews[0]['published_at'] ?? $allNews[0]['date'] ?? null;
$newsCountLabel = count($allNews) === 1 ? 'publicação visível' : 'publicações visíveis';
?>

<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="BioBanco.jpg" alt="Laboratório" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= e(imagePlaceholderUrl()) ?>'">
    <div class="absolute inset-0 bg-gradient-to-br from-green-dark/95 via-green-dark/90 to-green-mid/85"></div>
  </div>
  <div class="absolute inset-0 opacity-10">
    <div class="absolute top-10 right-20 w-64 h-64 border border-gold rounded-full"></div>
  </div>
  <div class="container mx-auto px-4 relative z-10">
    <div class="max-w-4xl mx-auto text-center">
      <div class="reveal inline-flex items-center gap-2 mb-4">
        <div class="h-px w-8 bg-gold"></div>
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Informações</span>
        <div class="h-px w-8 bg-gold"></div>
      </div>
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Notícias Gerais</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Acompanhe as publicações do biobanco com uma leitura clara, directa e organizada.</p>
      <div class="reveal delay-3 mt-8 flex flex-wrap items-center justify-center gap-3 text-sm">
        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-4 py-2 text-white/90">
          <i data-lucide="newspaper" class="w-4 h-4 text-gold"></i>
          <?= count($allNews) ?> <?= e($newsCountLabel) ?>
        </span>
        <?php if ($latestDate): ?>
        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-4 py-2 text-white/90">
          <i data-lucide="clock-3" class="w-4 h-4 text-gold"></i>
          Última atualização: <?= e(formatDatePT((string) $latestDate)) ?>
        </span>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full">
      <path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/>
    </svg>
  </div>
</section>

<section class="py-16 bg-background bg-pattern">
  <div class="container mx-auto px-4">
    <?php if (empty($allNews)): ?>
    <div class="text-center py-20">
      <i data-lucide="newspaper" class="w-16 h-16 text-gold mx-auto mb-4"></i>
      <p class="text-muted-foreground text-lg">Nenhuma notícia publicada de momento.</p>
    </div>
    <?php else: ?>
    <?php if (!empty($allNews)): ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 max-w-7xl mx-auto">
      <?php foreach ($allNews as $i => $news):
        $imgSrc = $news['image_url'] ?? $fallback;
        $excerpt = $news['excerpt'] ?? truncate((string) ($news['content'] ?? ''), 150);
      ?>
      <article class="reveal delay-<?= min((int)$i + 1, 6) ?> card-hover bg-white rounded-2xl overflow-hidden shadow-lg border border-border flex h-full flex-col">
        <div class="aspect-[16/10] overflow-hidden relative">
          <img src="<?= e($imgSrc) ?>" alt="<?= e($news['title'] ?? 'Notícia') ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" onerror="this.onerror=null;this.src='<?= e($fallback) ?>'">
          <div class="absolute top-4 left-4 rounded-full bg-white/90 px-3 py-1 text-[11px] font-semibold text-green-dark shadow-sm">
            <?= max(1, (int) ($news['reading_time'] ?? 1)) ?> min
          </div>
        </div>
        <div class="p-6 flex-1 flex flex-col">
          <div class="flex items-center gap-2 text-sm text-green-mid mb-3">
            <i data-lucide="calendar" class="w-4 h-4"></i>
            <span><?= e(formatDatePT((string) ($news['published_at'] ?? $news['date'] ?? ''))) ?></span>
          </div>
          <h3 class="font-display text-xl font-semibold text-green-dark mb-3 leading-tight news-card-title-clamp"><?= e($news['title'] ?? 'Sem título') ?></h3>
          <?php if (!empty($news['subtitle'])): ?>
          <p class="text-sm font-medium text-gold mb-3"><?= e($news['subtitle']) ?></p>
          <?php endif; ?>
          <p class="text-muted-foreground text-sm leading-relaxed mb-5 news-card-summary-clamp"><?= e($excerpt) ?></p>
          <p class="text-xs text-muted-foreground mb-5"><?= max(1, (int) ($news['reading_time'] ?? 1)) ?> min de leitura</p>
          <a href="#" data-page="noticia_detail" data-id="<?= (int) ($news['id'] ?? 0) ?>" class="mt-auto inline-flex items-center gap-2 text-gold font-medium text-sm hover:gap-3 transition-all">
            Ler mais <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
