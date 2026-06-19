<?php
require_once __DIR__ . '/../config/db.php';
header('Content-Type: text/html; charset=utf-8');

$offset = max(0, (int) ($_GET['offset'] ?? 0));
$limit = 6;
$response = apiGetJson('/portal/samples', ['limit' => $limit, 'offset' => $offset]);
$data = is_array($response['data'] ?? null) ? $response['data'] : [];
$samples = $data['items'] ?? [];
$fallback = imagePlaceholderUrl();

foreach ($samples as $s):
    $imgSrc = !empty($s['image_url']) ? $s['image_url'] : $fallback;
    $date = !empty($s['collected_at']) ? formatDatePT((string) $s['collected_at']) : null;
    $id = (int) ($s['id'] ?? 0);
    $species = e((string) ($s['species'] ?? 'Amostra'));
    $labCode = e((string) ($s['lab_code'] ?? '—'));
?>
<div class="reveal species-card card-hover bg-white rounded-xl overflow-hidden shadow-lg border border-border flex flex-col">
  <div class="aspect-[4/3] overflow-hidden">
    <img src="<?= e($imgSrc) ?>" alt="<?= $species ?>" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= $fallback ?>'">
  </div>
  <div class="p-6 flex-1 flex flex-col">
    <div class="flex items-start justify-between mb-3">
      <div>
        <h3 class="font-display text-xl font-semibold text-green-dark italic"><?= $species ?></h3>
        <p class="text-sm text-muted-foreground"><?= $labCode ?></p>
      </div>
      <?php if (!empty($s['sample_type'])): ?>
          <span class="px-3 py-1 bg-gold/10 text-gold text-xs font-medium rounded-full"><?= e($s['sample_type']) ?></span>
      <?php endif; ?>
    </div>
    <div class="space-y-2 text-sm text-muted-foreground mb-6">
      <?php if (!empty($s['field_code'])): ?>
          <div class="flex items-center gap-2"><i data-lucide="tag" class="h-4 w-4 text-green-mid shrink-0"></i><span><span class="font-medium text-green-dark">Cod:</span> <?= e($s['field_code']) ?></span></div>
      <?php endif; ?>
      <?php if ($date): ?>
          <div class="flex items-center gap-2"><i data-lucide="calendar" class="h-4 w-4 text-green-mid shrink-0"></i><span><?= e($date) ?></span></div>
      <?php endif; ?>
      <div class="flex items-center gap-2"><i data-lucide="droplets" class="h-4 w-4 text-green-mid shrink-0"></i><span><?= e((string)($s['sex']??'—')) ?> · <?= e((string)($s['age']??'—')) ?></span></div>
      <?php if (!empty($s['origin'])): ?>
          <div class="flex items-center gap-2"><i data-lucide="map-pin" class="h-4 w-4 text-green-mid shrink-0"></i><span><?= e($s['origin']) ?></span></div>
      <?php endif; ?>
    </div>

  </div>
</div>
<?php endforeach; ?>
