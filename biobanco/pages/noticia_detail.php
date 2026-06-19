<?php
require_once __DIR__ . '/../config/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    echo '<div class="min-h-screen flex items-center justify-center pt-20"><p class="text-muted-foreground">Notícia não encontrada.</p></div>';
    exit;
}

$response = apiGetJson('/portal/news/' . $id);
$news = is_array($response['data'] ?? null) ? $response['data'] : null;

if (!$news || !$response['ok']) {
    echo '<div class="min-h-screen flex items-center justify-center pt-20">
            <div class="text-center">
              <i data-lucide="alert-circle" class="w-16 h-16 text-gold mx-auto mb-4"></i>
              <h2 class="font-display text-2xl font-bold text-green-dark mb-2">Notícia não encontrada</h2>
              <p class="text-muted-foreground mb-6">A notícia que procura não existe, não está publicada ou foi removida.</p>
              <a href="#" data-page="noticias" class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white rounded-lg hover:bg-green-mid transition-colors">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>Voltar às Notícias
              </a>
            </div>
          </div>';
    exit;
}

$fallback = imagePlaceholderUrl();
$newsTitle = trim((string) ($news['title'] ?? 'Sem título'));
$imgSrc = trim((string) ($news['image_url'] ?? '')) ?: $fallback;
$templateMeta = newsTemplateMeta($news['layout_template'] ?? null);
$excerpt = trim((string) ($news['excerpt'] ?? ''));
$subtitle = trim((string) ($news['subtitle'] ?? ''));
$dateValue = (string) ($news['published_at'] ?? $news['date'] ?? '');
$readingTime = max(1, (int) ($news['reading_time'] ?? 1));
$leadText = $excerpt !== '' ? $excerpt : $subtitle;
$leadQuote = newsTemplateLeadQuote($news['content'] ?? '', $leadText);
$contentBlocks = extractRichTextBlocks($news['content'] ?? '');
$titleFontSize = normalizeNewsFontSize($news['title_font_size'] ?? null, 34, 24, 54);
$summaryFontSize = normalizeNewsFontSize($news['summary_font_size'] ?? null, 24, 18, 34);
$bodyFontSize = normalizeNewsFontSize($news['body_font_size'] ?? null, 17, 14, 24);
$inlineImageSize = in_array(($news['inline_images_size'] ?? null), ['small', 'medium', 'large'], true)
    ? (string) $news['inline_images_size']
    : 'medium';
$toRem = static fn (int $pt): string => rtrim(rtrim(number_format($pt / 12, 3, '.', ''), '0'), '.');
$responsiveVars = static function (string $prefix, int $size, int $min, float $ratio) use ($toRem): string {
    $floor = max($min, (int) round($size * $ratio));

    return '--' . $prefix . '-min:' . $toRem($floor) . 'rem;--' . $prefix . '-max:' . $toRem($size) . 'rem;';
};
$titleStyle = $responsiveVars('news-title', $titleFontSize, 24, 0.72);
$bodyStyle = $responsiveVars('news-body', $bodyFontSize, 14, 0.9);
$leadStyle = $responsiveVars('news-summary', $summaryFontSize, 18, 0.8);

$inlineImages = [];
$dynamicInlineImages = is_array($news['inline_images'] ?? null) ? $news['inline_images'] : [];

foreach (array_values($dynamicInlineImages) as $position => $image) {
    if (!is_array($image)) {
        continue;
    }

    $src = trim((string) ($image['image_url'] ?? storageUrlVersioned($image['image_path'] ?? null, $news['updated_at'] ?? null)));

    if ($src === '') {
        continue;
    }

    $inlineImages[] = [
        'src' => $src,
        'alt' => trim((string) ($image['alt'] ?? '')) !== ''
            ? trim((string) $image['alt'])
            : $newsTitle . ' — imagem complementar ' . ($position + 1),
        'caption' => trim((string) ($image['caption'] ?? '')),
        'insert_after' => normalizeNewsInsertAfter($image['insert_after'] ?? null),
    ];
}

if ($inlineImages === []) {
    $inlineImageMap = [
        'inline_image_primary' => [
            'src' => trim((string) ($news['inline_image_primary_url'] ?? storageUrlVersioned($news['inline_image_primary_path'] ?? null, $news['updated_at'] ?? null))),
            'alt' => trim((string) ($news['inline_image_primary_alt'] ?? '')),
            'caption' => trim((string) ($news['inline_image_primary_caption'] ?? '')),
            'insert_after' => normalizeNewsInsertAfter($news['inline_image_primary_insert_after'] ?? null),
        ],
        'inline_image_secondary' => [
            'src' => trim((string) ($news['inline_image_secondary_url'] ?? storageUrlVersioned($news['inline_image_secondary_path'] ?? null, $news['updated_at'] ?? null))),
            'alt' => trim((string) ($news['inline_image_secondary_alt'] ?? '')),
            'caption' => trim((string) ($news['inline_image_secondary_caption'] ?? '')),
            'insert_after' => normalizeNewsInsertAfter($news['inline_image_secondary_insert_after'] ?? null),
        ],
    ];

    $inlineImageOrder = $news['inline_images_order'] ?? [];

    if (!is_array($inlineImageOrder)) {
        $inlineImageOrder = preg_split('/\s*,\s*/', (string) $inlineImageOrder, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }

    $inlineImageOrder = array_values(array_unique(array_filter(
        $inlineImageOrder,
        static fn ($field): bool => is_string($field) && array_key_exists($field, $inlineImageMap)
    )));

    foreach (array_keys($inlineImageMap) as $field) {
        if (!in_array($field, $inlineImageOrder, true)) {
            $inlineImageOrder[] = $field;
        }
    }

    foreach ($inlineImageOrder as $position => $field) {
        $image = $inlineImageMap[$field];

        if (($image['src'] ?? '') === '') {
            continue;
        }

        $image['alt'] = ($image['alt'] ?? '') !== ''
            ? $image['alt']
            : $newsTitle . ' — imagem complementar ' . ($position + 1);
        $inlineImages[] = $image;
    }
}

$inlineImagesByPosition = [];
$contentBlockCount = count($contentBlocks);

foreach ($inlineImages as $image) {
    $position = $image['insert_after'] ?? null;
    $key = ($position !== null && $contentBlockCount > 0 && $position <= $contentBlockCount)
        ? (string) $position
        : 'after_all';

    $inlineImagesByPosition[$key] ??= [];
    $inlineImagesByPosition[$key][] = $image;
}

$renderInlineImageGroup = static function (array $images, string $size, string $fallback): string {
    if ($images === []) {
        return '';
    }

    $html = '<div class="news-inline-gallery news-inline-gallery--' . e($size) . ' ' . (count($images) === 2 ? 'is-two' : '') . '">';

    foreach ($images as $image) {
        $html .= '<figure class="news-inline-media">';
        $html .= '<img src="' . e((string) ($image['src'] ?? '')) . '" alt="' . e((string) ($image['alt'] ?? '')) . '" onerror="this.onerror=null;this.src=\'' . e($fallback) . '\'">';

        if (($image['caption'] ?? '') !== '') {
            $html .= '<figcaption class="news-inline-caption">' . e((string) $image['caption']) . '</figcaption>';
        }

        $html .= '</figure>';
    }

    return $html . '</div>';
};
?>

<section class="pt-32 pb-20 bg-background bg-pattern">
  <div class="container mx-auto px-4">
    <div class="max-w-[110rem] mx-auto">
      <div class="reveal mb-8">
        <a href="#" data-page="noticias" class="inline-flex items-center gap-2 text-green-mid hover:text-gold transition-colors font-medium">
          <i data-lucide="arrow-left" class="w-5 h-5"></i>
          Voltar às Notícias
        </a>
      </div>

      <article class="reveal delay-1 bg-white rounded-[34px] p-6 md:p-8 lg:p-10 xl:px-12 shadow-lg border border-border overflow-hidden">
        <div class="max-w-[88rem] mx-auto space-y-10">
        <?php if ($templateMeta['key'] === 'spotlight_split'): ?>
        <div class="grid xl:grid-cols-[minmax(0,1fr),minmax(320px,34rem)] gap-8 xl:gap-10 items-start">
          <header class="w-full">
            <h1 class="font-display font-bold text-green-dark leading-[1.04] news-balanced-title news-title-responsive" style="<?= e($titleStyle) ?>"><?= e($newsTitle) ?></h1>
            <?php if ($subtitle !== ''): ?>
            <p class="text-gold text-lg md:text-xl leading-relaxed mt-4"><?= e($subtitle) ?></p>
            <?php endif; ?>
            <?php if ($leadText !== ''): ?>
            <div class="mt-8">
              <div class="inline-flex items-center gap-2 rounded-full bg-gold/10 text-green-dark px-4 py-2 text-[11px] uppercase tracking-[0.2em] font-semibold mb-4">
                <span class="inline-block w-2.5 h-2.5 rounded-[4px] bg-gold"></span>
                Resumo editorial
              </div>
              <div class="news-editorial-summary-panel">
                <h2 class="font-display news-editorial-summary-text news-summary-responsive" style="<?= e($leadStyle) ?>"><?= e($leadText) ?></h2>
              </div>
            </div>
            <?php endif; ?>
          </header>

          <div class="news-visual-frame news-visual-frame--cover xl:sticky xl:top-28">
            <img src="<?= e($imgSrc) ?>" alt="<?= e($newsTitle) ?>" onerror="this.onerror=null;this.src='<?= e($fallback) ?>'">
          </div>
        </div>
        <?php else: ?>
        <header class="w-full">
          <h1 class="font-display font-bold text-green-dark leading-[1.03] news-balanced-title news-title-responsive" style="<?= e($titleStyle) ?>"><?= e($newsTitle) ?></h1>
          <?php if ($subtitle !== ''): ?>
          <p class="text-gold text-lg md:text-xl leading-relaxed mt-4"><?= e($subtitle) ?></p>
          <?php endif; ?>
        </header>

        <div class="news-visual-frame news-visual-frame--cover">
          <img src="<?= e($imgSrc) ?>" alt="<?= e($newsTitle) ?>" onerror="this.onerror=null;this.src='<?= e($fallback) ?>'">
        </div>

        <?php if ($leadText !== ''): ?>
        <div class="w-full">
          <div class="inline-flex items-center gap-2 rounded-full bg-gold/10 text-green-dark px-4 py-2 text-[11px] uppercase tracking-[0.2em] font-semibold mb-4">
            <span class="inline-block w-2.5 h-2.5 rounded-[4px] bg-gold"></span>
            Resumo editorial
          </div>
          <div class="news-editorial-summary-panel">
            <h2 class="font-display news-editorial-summary-text news-summary-responsive" style="<?= e($leadStyle) ?>"><?= e($leadText) ?></h2>
          </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>

        <div class="rich-text w-full news-body-responsive" style="<?= e($bodyStyle) ?>">
          <?php foreach ($contentBlocks as $index => $blockHtml): ?>
          <?= $blockHtml ?>
          <?php
          $positionKey = (string) ($index + 1);
          if (!empty($inlineImagesByPosition[$positionKey])) {
              echo $renderInlineImageGroup($inlineImagesByPosition[$positionKey], $inlineImageSize, $fallback);
          }
          ?>
          <?php endforeach; ?>
          <?php if (!empty($inlineImagesByPosition['after_all'])): ?>
          <?= $renderInlineImageGroup($inlineImagesByPosition['after_all'], $inlineImageSize, $fallback) ?>
          <?php endif; ?>
        </div>

        <div class="mt-10 rounded-[28px] bg-green-dark text-white p-6 md:p-7 shadow-sm w-full">
          <p class="text-[11px] uppercase tracking-[0.18em] text-gold font-semibold mb-3">Menção em destaque</p>
          <blockquote class="text-lg md:text-xl leading-relaxed font-medium border-l-4 border-gold pl-4">
            “<?= e($leadQuote) ?>”
          </blockquote>
        </div>

        <div class="mt-10 bg-beige rounded-[24px] p-5 md:p-6 w-full">
          <div class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-[11px] uppercase tracking-[0.2em] font-semibold text-green-dark border border-border mb-4">
            <span class="inline-block w-2.5 h-2.5 rounded-[4px] bg-gold"></span>
            Resumo rápido
          </div>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6 text-sm text-muted-foreground">
            <div>
              <p class="font-semibold text-green-dark mb-1">Publicado em</p>
              <p><?= e(formatDatePT($dateValue)) ?></p>
            </div>
            <div>
              <p class="font-semibold text-green-dark mb-1">Leitura estimada</p>
              <p><?= $readingTime ?> min</p>
            </div>
          </div>
        </div>
        </div>
      </article>

      <div class="reveal delay-3 text-center mt-10">
        <a href="#" data-page="noticias" class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white font-medium rounded-lg hover:bg-green-mid transition-colors">
          <i data-lucide="arrow-left" class="w-5 h-5"></i>
          Ver Todas as Notícias
        </a>
      </div>
    </div>
  </div>
</section>
