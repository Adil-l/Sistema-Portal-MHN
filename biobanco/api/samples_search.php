<?php
/**
 * api/samples_search.php
 * Endpoint AJAX — pesquisa de amostras publicadas.
 *
 * Passa pela API pública do portal (/portal/samples?q=&type=), que já aplica
 * as definições de visibilidade por amostra. Assim a pesquisa nunca expõe
 * campos que a listagem pública esconde, e não depende de uma ligação PDO
 * directa ao MySQL.
 *
 * GET ?q=texto&type=Tecido
 * Retorna JSON: { html: string, total: int }
 */
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json; charset=UTF-8');

/* ── Parâmetros ── */
$q    = trim((string) ($_GET['q']    ?? ''));
$type = trim((string) ($_GET['type'] ?? ''));

if ($q === '' && $type === '') {
    echo json_encode(['html' => '', 'total' => 0], JSON_UNESCAPED_UNICODE);
    exit;
}

/* ── Pedido à API pública (visibilidade aplicada no servidor) ── */
$response = apiGetJson('/portal/samples', [
    'q'      => $q,
    'type'   => $type,
    'limit'  => 100,
    'offset' => 0,
]);

if (!($response['ok'] ?? false) || !is_array($response['data'] ?? null)) {
    http_response_code(502);
    echo json_encode(
        ['html' => '', 'total' => 0, 'error' => 'Erro ao comunicar com a API do portal.'],
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

$data     = $response['data'];
$samples  = is_array($data['items'] ?? null) ? $data['items'] : [];
$total    = (int) ($data['total'] ?? count($samples));
$fallback = imagePlaceholderUrl();

/* ── Renderiza cards (apenas com os campos que a API devolveu) ── */
$html = '';
foreach ($samples as $i => $s) {
    $imgSrc = !empty($s['image_url']) ? $s['image_url'] : $fallback;
    $date   = !empty($s['collected_at']) ? formatDatePT((string) $s['collected_at']) : '';
    $d      = ' delay-' . min($i + 1, 6);

    $rows = '';
    if (!empty($s['field_code'])) {
        $rows .= '
            <div class="flex items-center gap-2">
              <i data-lucide="tag" class="h-4 w-4 text-green-mid shrink-0"></i>
              <span><span class="font-medium text-green-dark">Cod:</span> ' . e((string) $s['field_code']) . '</span>
            </div>';
    }
    if (!empty($s['sample_type'])) {
        $rows .= '
            <div class="flex items-center gap-2">
              <i data-lucide="flask-conical" class="h-4 w-4 text-green-mid shrink-0"></i>
              <span>' . e((string) $s['sample_type']) . '</span>
            </div>';
    }
    if ($date !== '') {
        $rows .= '
            <div class="flex items-center gap-2">
              <i data-lucide="calendar" class="h-4 w-4 text-green-mid shrink-0"></i>
              <span>' . e($date) . '</span>
            </div>';
    }
    if (!empty($s['sex']) || !empty($s['age'])) {
        $rows .= '
            <div class="flex items-center gap-2">
              <i data-lucide="droplets" class="h-4 w-4 text-green-mid shrink-0"></i>
              <span>' . e((string) ($s['sex'] ?? '—')) . ' · ' . e((string) ($s['age'] ?? '—')) . '</span>
            </div>';
    }
    if (!empty($s['origin'])) {
        $rows .= '
            <div class="flex items-center gap-2">
              <i data-lucide="map-pin" class="h-4 w-4 text-green-mid shrink-0"></i>
              <span>' . e((string) $s['origin']) . '</span>
            </div>';
    }

    $species = e((string) ($s['species'] ?? 'Amostra'));
    $labCode = e((string) ($s['lab_code'] ?? '—'));
    $typeTag = !empty($s['sample_type'])
        ? '<span class="px-3 py-1 bg-gold/10 text-gold text-xs font-medium rounded-full">' . e((string) $s['sample_type']) . '</span>'
        : '';

    $html .= '
      <div class="reveal' . $d . ' species-card card-hover bg-white rounded-xl overflow-hidden shadow-lg border border-border flex flex-col">
        <div class="aspect-[4/3] overflow-hidden">
          <img src="' . e($imgSrc) . '" alt="' . $species . '"
               class="w-full h-full object-cover"
               onerror="this.onerror=null;this.src=\'' . $fallback . '\'">
        </div>
        <div class="p-6 flex-1 flex flex-col">
          <div class="flex items-start justify-between mb-3">
            <div>
              <h3 class="font-display text-xl font-semibold text-green-dark italic">' . $species . '</h3>
              <p class="text-sm text-muted-foreground">' . $labCode . '</p>
            </div>
            ' . $typeTag . '
          </div>
          <div class="space-y-2 text-sm text-muted-foreground mb-6">' . $rows . '
          </div>
        </div>
      </div>';
}

echo json_encode(['html' => $html, 'total' => $total], JSON_UNESCAPED_UNICODE);
