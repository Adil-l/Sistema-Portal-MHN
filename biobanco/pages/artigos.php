<?php
require_once __DIR__ . '/../config/db.php';

// ── Endpoint AJAX de pesquisa ─────────────────────────────────────────────────
// Quando chamado com ?ajax=1&q=termo, devolve JSON e termina.
if (!empty($_GET['ajax']) && isset($_GET['q'])) {
    header('Content-Type: application/json; charset=UTF-8');
    $q = mb_strtolower(trim((string) ($_GET['q'] ?? '')));

    $response = apiGetJson('/portal/articles');
    $all = is_array($response['data'] ?? null) ? $response['data'] : (is_array($response) && array_is_list($response) ? $response : []);

    if ($q === '') {
        echo json_encode(['data' => $all, 'total' => count($all)]);
        exit;
    }

    $filtered = array_values(array_filter($all, function (array $art) use ($q): bool {
        return str_contains(mb_strtolower((string) ($art['title']       ?? '')), $q)
            || str_contains(mb_strtolower((string) ($art['authors']     ?? '')), $q)
            || str_contains(mb_strtolower((string) ($art['excerpt']     ?? '')), $q)
            || str_contains(mb_strtolower((string) ($art['description'] ?? '')), $q)
            || str_contains(mb_strtolower((string) ($art['year']        ?? '')), $q);
    }));

    echo json_encode(['data' => $filtered, 'total' => count($filtered)]);
    exit;
}
// ─────────────────────────────────────────────────────────────────────────────

$response = apiGetJson('/portal/articles');
$articles = array_filter(
    (is_array($response['data'] ?? null) ? $response['data'] : (is_array($response) && array_is_list($response) ? $response : [])),
    'is_array'
);
$articlesJson = json_encode($articles, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
$pdfCount = count(array_filter($articles, fn ($article) => !empty($article['pdf_url'] ?? null)));
$articleCountLabel = count($articles) === 1 ? 'artigo público' : 'artigos públicos';
$pdfCountLabel = $pdfCount === 1 ? 'PDF disponível' : 'PDFs disponíveis';
?>

<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="BioBanco.jpg" alt="Pesquisa" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= e(imagePlaceholderUrl()) ?>'">
    <div class="absolute inset-0 bg-gradient-to-br from-green-dark/95 via-green-dark/90 to-green-mid/85"></div>
  </div>
  <div class="absolute inset-0 opacity-10">
    <div class="absolute top-10 right-20 w-64 h-64 border border-gold rounded-full"></div>
  </div>
  <div class="container mx-auto px-4 relative z-10">
    <div class="max-w-4xl mx-auto text-center">
      <div class="reveal inline-flex items-center gap-2 mb-4">
        <div class="h-px w-8 bg-gold"></div>
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Publicações</span>
        <div class="h-px w-8 bg-gold"></div>
      </div>
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Artigos Científicos</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Biblioteca pública com resumo, autores e uma pré-visualização simples antes do download.</p>
      <div class="reveal delay-3 mt-8 flex flex-wrap items-center justify-center gap-3 text-sm">
        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-4 py-2 text-white/90">
          <i data-lucide="library" class="w-4 h-4 text-gold"></i>
          <?= count($articles) ?> <?= e($articleCountLabel) ?>
        </span>
        <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-4 py-2 text-white/90">
          <i data-lucide="file-badge" class="w-4 h-4 text-gold"></i>
          <?= $pdfCount ?> <?= e($pdfCountLabel) ?>
        </span>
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

    <?php if (empty($articles)): ?>
    <!-- Estado vazio global -->
    <div class="text-center py-20 max-w-lg mx-auto">
      <i data-lucide="file-text" class="w-16 h-16 text-gold mx-auto mb-4"></i>
      <h3 class="font-display text-xl font-semibold text-green-dark mb-2">Nenhum artigo publicado</h3>
      <p class="text-muted-foreground">Os artigos científicos serão listados aqui quando disponíveis.</p>
    </div>
    <?php else: ?>

    <!-- ── Barra de pesquisa ──────────────────────────────────────────────── -->
    <div class="reveal max-w-7xl mx-auto mb-10">
      <div class="bg-white rounded-2xl shadow-sm border border-border p-4 md:p-5">
        <div class="flex flex-col md:flex-row gap-3">
          <!-- Campo principal -->
          <div class="relative flex-1">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-green-mid">
              <svg id="search-icon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
              </svg>
              <svg id="search-spinner" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
              </svg>
            </span>
            <input
              id="article-search"
              type="search"
              placeholder="Pesquisar por título, autor, ano…"
              autocomplete="off"
              class="w-full pl-11 pr-4 py-3 rounded-xl border border-border bg-background text-green-dark placeholder:text-muted-foreground text-sm focus:outline-none focus:ring-2 focus:ring-green-mid/40 focus:border-green-mid transition"
            >
          </div>
          <!-- Botão limpar (oculto por padrão) -->
          <button
            id="search-clear"
            type="button"
            aria-label="Limpar pesquisa"
            class="hidden items-center justify-center gap-2 px-5 py-3 border border-border text-muted-foreground font-medium rounded-xl hover:border-green-mid hover:text-green-mid transition-colors shrink-0"
          >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Limpar
          </button>
        </div>
        <!-- Contador de resultados -->
        <div id="search-count" class="hidden mt-3 flex items-center gap-2 text-sm text-muted-foreground">
          <i data-lucide="info" class="w-4 h-4 text-green-mid shrink-0"></i>
          <span>
            <span id="search-count-number" class="font-semibold text-green-dark">0</span>
            resultado<span id="search-count-plural">s</span>
            encontrado<span id="search-count-plural2">s</span>
            para &ldquo;<span id="search-count-term" class="italic text-green-dark"></span>&rdquo;
          </span>
        </div>
      </div>
    </div>
    <!-- ─────────────────────────────────────────────────────────────────────── -->

    <!-- Grid de artigos -->
    <div id="articles-grid" class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8 max-w-7xl mx-auto">
      <?php foreach ($articles as $i => $art):
        $pdfUrl = $art['pdf_url'] ?? null;
      ?>
      <article
        class="article-card reveal delay-<?= min((int)$i + 1, 6) ?> card-hover bg-white rounded-2xl shadow-lg border border-border flex flex-col overflow-hidden"
        data-id="<?= (int) ($art['id'] ?? 0) ?>"
      >
        <?php if (!empty($art['image_url'])): ?>
        <div class="aspect-video w-full overflow-hidden border-b border-border">
          <img src="<?= e($art['image_url']) ?>" alt="<?= e($art['title'] ?? '') ?>" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105" onerror="this.onerror=null;this.src='<?= e(imagePlaceholderUrl()) ?>'">
        </div>
        <?php endif; ?>
        
        <div class="p-6 md:p-7 flex flex-col flex-1 gap-5">
          <!-- Cabeçalho -->
          <div class="flex items-start justify-between gap-4">
          <div class="flex flex-wrap items-center gap-3 text-xs uppercase tracking-[0.16em] text-green-mid font-semibold">
            <span class="inline-flex items-center gap-1">
              <i data-lucide="calendar" class="w-4 h-4"></i>
              <?= e((string) ($art['year'] ?? '—')) ?>
            </span>
            <span class="inline-flex items-center gap-1">
              <i data-lucide="clock-3" class="w-4 h-4"></i>
              <?= max(1, (int) ($art['reading_time'] ?? 1)) ?> min
            </span>
          </div>
          <span class="inline-flex items-center gap-2 rounded-full bg-gold/10 text-gold px-3 py-1 text-[11px] font-semibold whitespace-nowrap">
            <i data-lucide="library" class="w-4 h-4"></i>
            Biblioteca
          </span>
        </div>

        <!-- Título e autor -->
        <div>
          <h3 class="font-display text-2xl font-bold text-green-dark leading-tight"><?= e($art['title'] ?? 'Sem título') ?></h3>
          <p class="text-sm text-muted-foreground mt-1"><?= e($art['authors'] ?? 'Autores não indicados') ?></p>
        </div>

        <!-- Descrição/resumo -->
        <p class="text-muted-foreground leading-relaxed text-sm"><?= e($art['excerpt'] ?? truncate((string) ($art['description'] ?? ''), 220)) ?></p>

        <!-- Prévia rápida -->
        <div class="rounded-2xl bg-beige border border-border p-4">
          <p class="text-[11px] uppercase tracking-[0.18em] text-gold font-semibold mb-2">Prévia rápida</p>
          <p class="text-sm text-muted-foreground leading-relaxed"><?= e(truncate((string) ($art['excerpt'] ?? $art['description'] ?? ''), 120)) ?></p>
        </div>

        <!-- Botões -->
        <div class="flex flex-wrap gap-3 mt-auto">
          <button type="button" onclick="openArticlePreview(<?= (int) ($art['id'] ?? 0) ?>)" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-green-dark/20 text-green-dark text-sm font-medium rounded-lg hover:bg-green-dark hover:text-white transition-colors">
            <i data-lucide="scan-search" class="w-4 h-4"></i>
            Pré-visualizar
          </button>
          <?php if ($pdfUrl): ?>
          <a href="<?= e($pdfUrl) ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-dark text-white text-sm font-medium rounded-lg hover:bg-green-mid transition-colors">
            <i data-lucide="eye" class="w-4 h-4"></i>
            Abrir PDF
          </a>
          <a href="<?= e($pdfUrl) ?>" download class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-700 text-white text-sm font-medium rounded-lg hover:bg-red-800 transition-colors">
            <i data-lucide="download" class="w-4 h-4"></i>
            Baixar PDF
          </a>
          <?php else: ?>
          <span class="inline-flex items-center gap-2 px-5 py-2.5 bg-muted text-muted-foreground text-sm font-medium rounded-lg cursor-not-allowed">
            <i data-lucide="file-x" class="w-4 h-4"></i>
            PDF não disponível
          </span>
          <?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <!-- Estado vazio de pesquisa -->
    <div id="search-empty" class="hidden text-center py-20 max-w-lg mx-auto">
      <i data-lucide="search-x" class="w-14 h-14 text-gold mx-auto mb-4"></i>
      <h3 class="font-display text-xl font-semibold text-green-dark mb-2">Nenhum resultado encontrado</h3>
      <p class="text-muted-foreground mb-6">Tente pesquisar por outro título, autor ou ano de publicação.</p>
      <button type="button" id="search-empty-clear"
        class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-dark text-white text-sm font-medium rounded-lg hover:bg-green-mid transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        Limpar pesquisa
      </button>
    </div>

    <?php endif; ?>
  </div>
</section>

<!-- ── Modal de pré-visualização ───────────────────────────────────────────── -->
<div id="article-preview-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
  <div class="bg-white w-full max-w-4xl max-h-[88vh] rounded-3xl shadow-2xl overflow-hidden border border-border">
    <div class="flex items-center justify-between gap-4 px-6 py-5 border-b border-border bg-beige">
      <div>
        <p class="text-[11px] uppercase tracking-[0.18em] text-gold font-semibold">Pré-visualização</p>
        <h3 id="article-preview-title" class="font-display text-2xl font-semibold text-green-dark">Artigo científico</h3>
        <p id="article-preview-meta" class="text-sm text-muted-foreground mt-1">Autores · Ano</p>
      </div>
      <button type="button" onclick="closeArticlePreview()" class="inline-flex items-center justify-center w-10 h-10 rounded-full border border-border text-green-dark hover:bg-white transition-colors">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>
    <div class="grid grid-cols-1 xl:grid-cols-[1fr,0.9fr] gap-0 max-h-[calc(88vh-88px)] overflow-hidden">
      <div class="p-6 overflow-y-auto">
        <div id="article-preview-excerpt" class="text-lg text-green-dark/80 leading-relaxed font-medium border-l-4 border-gold pl-5 mb-6"></div>
        <div id="article-preview-description" class="rich-text"></div>
      </div>
      <div class="bg-background border-l border-border p-6 overflow-y-auto">
        <div class="bg-white rounded-2xl border border-border p-4 shadow-sm mb-4">
          <p class="text-[11px] uppercase tracking-[0.18em] text-gold font-semibold mb-2">Documento</p>
          <div id="article-preview-frame" class="rounded-xl overflow-hidden bg-beige min-h-[260px] flex items-center justify-center text-muted-foreground text-sm text-center p-6">
            Sem PDF associado a este artigo.
          </div>
        </div>
        <div class="flex flex-wrap gap-3">
          <a id="article-preview-open" href="#" target="_blank" rel="noopener noreferrer" class="hidden inline-flex items-center gap-2 px-5 py-2.5 bg-green-dark text-white text-sm font-medium rounded-lg hover:bg-green-mid transition-colors">
            <i data-lucide="eye" class="w-4 h-4"></i>
            Abrir PDF
          </a>
          <a id="article-preview-download" href="#" download class="hidden inline-flex items-center gap-2 px-5 py-2.5 bg-red-700 text-white text-sm font-medium rounded-lg hover:bg-red-800 transition-colors">
            <i data-lucide="download" class="w-4 h-4"></i>
            Baixar PDF
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  // ── Dados ──────────────────────────────────────────────────────────────────
  const allArticles = <?= $articlesJson ?: '[]' ?>;
  const articleMap  = new Map(allArticles.map(a => [String(a.id), a]));

  // ── DOM ────────────────────────────────────────────────────────────────────
  const modal         = document.getElementById('article-preview-modal');
  const searchInput   = document.getElementById('article-search');
  const searchClear   = document.getElementById('search-clear');
  const emptyClear    = document.getElementById('search-empty-clear');
  const searchIcon    = document.getElementById('search-icon');
  const searchSpinner = document.getElementById('search-spinner');
  const searchCount   = document.getElementById('search-count');
  const countNumber   = document.getElementById('search-count-number');
  const countPlural   = document.getElementById('search-count-plural');
  const countPlural2  = document.getElementById('search-count-plural2');
  const countTerm     = document.getElementById('search-count-term');
  const grid          = document.getElementById('articles-grid');
  const emptyState    = document.getElementById('search-empty');

  if (!searchInput || !grid) return;

  // URL AJAX: mesma página com ?ajax=1&q=
  const ajaxBase = window.location.pathname + window.location.search.replace(/[?&]ajax=1.*$/, '') + (window.location.search ? '&' : '?') + 'ajax=1&q=';

  let debounceTimer    = null;
  let abortController  = null;

  // ── Helpers ────────────────────────────────────────────────────────────────
  function esc(s) {
    return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
  }

  function trunc(s, len) {
    const plain = String(s ?? '').replace(/<[^>]*>/g, '');
    return plain.length > len ? plain.slice(0, len) + '…' : plain;
  }

  function setLoading(on) {
    searchIcon.classList.toggle('hidden', on);
    searchSpinner.classList.toggle('hidden', !on);
  }

  function updateCount(total, term) {
    if (!term) { searchCount.classList.add('hidden'); return; }
    countNumber.textContent  = total;
    countTerm.textContent    = term;
    countPlural.textContent  = total === 1 ? '' : 's';
    countPlural2.textContent = total === 1 ? '' : 's';
    searchCount.classList.remove('hidden');
  }

  // ── Template de card (JS) ──────────────────────────────────────────────────
  function buildCard(art) {
    const id       = parseInt(art.id ?? 0, 10);
    const pdfUrl   = esc(art.pdf_url ?? '');
    const hasPdf   = !!art.pdf_url;
    const year     = esc(art.year ?? '—');
    const mins     = Math.max(1, parseInt(art.reading_time ?? 1, 10));
    const title    = esc(art.title ?? 'Sem título');
    const authors  = esc(art.authors ?? 'Autores não indicados');
    const excerpt  = esc(trunc(art.excerpt ?? art.description ?? '', 220));
    const preview  = esc(trunc(art.excerpt ?? art.description ?? '', 120));

    const pdfBtns = hasPdf
      ? `<a href="${pdfUrl}" target="_blank" rel="noopener noreferrer"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-dark text-white text-sm font-medium rounded-lg hover:bg-green-mid transition-colors">
           <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
           Abrir PDF</a>
         <a href="${pdfUrl}" download
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-red-700 text-white text-sm font-medium rounded-lg hover:bg-red-800 transition-colors">
           <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
           Baixar PDF</a>`
      : `<span class="inline-flex items-center gap-2 px-5 py-2.5 bg-muted text-muted-foreground text-sm font-medium rounded-lg cursor-not-allowed">
           <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
           PDF não disponível</span>`;

    return `
      <article class="article-card card-hover bg-white rounded-2xl p-6 md:p-7 shadow-lg border border-border flex flex-col gap-5
                      opacity-0 translate-y-2 transition-all duration-300 ease-out" data-id="${id}">
        <div class="flex items-start justify-between gap-4">
          <div class="flex flex-wrap items-center gap-3 text-xs uppercase tracking-[0.16em] text-green-mid font-semibold">
            <span class="inline-flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
              ${year}
            </span>
            <span class="inline-flex items-center gap-1">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              ${mins} min
            </span>
          </div>
          <span class="inline-flex items-center gap-2 rounded-full bg-gold/10 text-gold px-3 py-1 text-[11px] font-semibold whitespace-nowrap">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
            Biblioteca
          </span>
        </div>
        <div>
          <h3 class="font-display text-2xl font-bold text-green-dark leading-tight">${title}</h3>
          <p class="text-sm text-muted-foreground mt-1">${authors}</p>
        </div>
        <p class="text-muted-foreground leading-relaxed text-sm">${excerpt}</p>
        <div class="rounded-2xl bg-beige border border-border p-4">
          <p class="text-[11px] uppercase tracking-[0.18em] text-gold font-semibold mb-2">Prévia rápida</p>
          <p class="text-sm text-muted-foreground leading-relaxed">${preview}</p>
        </div>
        <div class="flex flex-wrap gap-3 mt-auto">
          <button type="button" onclick="openArticlePreview(${id})"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-green-dark/20 text-green-dark text-sm font-medium rounded-lg hover:bg-green-dark hover:text-white transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
            Pré-visualizar
          </button>
          ${pdfBtns}
        </div>
      </article>`;
  }

  // ── Renderiza grid ─────────────────────────────────────────────────────────
  function renderCards(list) {
    if (!list.length) {
      grid.innerHTML = '';
      grid.classList.add('hidden');
      emptyState.classList.remove('hidden');
      if (typeof lucide !== 'undefined') lucide.createIcons();
      return;
    }
    emptyState.classList.add('hidden');
    grid.classList.remove('hidden');
    grid.innerHTML = list.map(buildCard).join('');

    // Entrada escalonada
    grid.querySelectorAll('.article-card').forEach((card, i) => {
      setTimeout(() => card.classList.remove('opacity-0', 'translate-y-2'), i * 55);
    });
  }

  // ── Pesquisa AJAX ──────────────────────────────────────────────────────────
  async function doSearch(term) {
    if (abortController) abortController.abort();
    abortController = new AbortController();
    setLoading(true);

    try {
      const res  = await fetch(ajaxBase + encodeURIComponent(term), {
        signal:  abortController.signal,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      if (!res.ok) throw new Error('network');
      const json = await res.json();
      const data = Array.isArray(json.data) ? json.data : [];
      data.forEach(a => articleMap.set(String(a.id), a));
      renderCards(data);
      updateCount(data.length, term);
    } catch (err) {
      if (err.name === 'AbortError') return;
      // Fallback cliente (sem rede ou erro)
      const q = term.toLowerCase();
      const filtered = allArticles.filter(a =>
        [a.title, a.authors, a.excerpt, a.description, a.year]
          .some(f => String(f ?? '').toLowerCase().includes(q))
      );
      renderCards(filtered);
      updateCount(filtered.length, term);
    } finally {
      setLoading(false);
    }
  }

  // ── Reset ──────────────────────────────────────────────────────────────────
  function resetSearch() {
    searchInput.value = '';
    searchClear.classList.replace('flex', 'hidden');
    searchCount.classList.add('hidden');
    emptyState.classList.add('hidden');
    grid.classList.remove('hidden');
    setLoading(false);
    renderCards(allArticles);
  }

  // ── Eventos ────────────────────────────────────────────────────────────────
  searchInput.addEventListener('input', function () {
    const term = this.value.trim();
    searchClear.classList.toggle('hidden', !term);
    searchClear.classList.toggle('flex', !!term);
    clearTimeout(debounceTimer);
    if (!term) { resetSearch(); return; }
    debounceTimer = setTimeout(() => doSearch(term), 350);
  });

  searchClear.addEventListener('click', resetSearch);
  emptyClear?.addEventListener('click', resetSearch);

  // ── Modal ──────────────────────────────────────────────────────────────────
  window.openArticlePreview = function (id) {
    const art = articleMap.get(String(id));
    if (!art || !modal) return;

    document.getElementById('article-preview-title').textContent   = art.title   || 'Artigo científico';
    document.getElementById('article-preview-meta').textContent    = `${art.authors || 'Autores'} · ${art.year || 'Ano'} · ${Math.max(1, parseInt(art.reading_time || 1, 10))} min`;
    document.getElementById('article-preview-excerpt').textContent = art.excerpt || 'Sem resumo disponível.';
    document.getElementById('article-preview-description').innerHTML = art.description || '<p>Sem descrição disponível.</p>';

    const frame    = document.getElementById('article-preview-frame');
    const openLink = document.getElementById('article-preview-open');
    const dlLink   = document.getElementById('article-preview-download');

    if (art.pdf_url) {
      frame.innerHTML = `<iframe src="${art.pdf_url}#toolbar=0&navpanes=0&scrollbar=1" title="Pré-visualização do PDF" class="w-full h-[340px] bg-white"></iframe>`;
      openLink.href   = art.pdf_url;
      dlLink.href     = art.pdf_url;
      openLink.classList.remove('hidden');
      dlLink.classList.remove('hidden');
    } else {
      frame.innerHTML = 'Sem PDF associado a este artigo.';
      openLink.classList.add('hidden');
      dlLink.classList.add('hidden');
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (typeof lucide !== 'undefined') lucide.createIcons();
  };

  window.closeArticlePreview = function () {
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  };

  modal?.addEventListener('click', e => { if (e.target === modal) window.closeArticlePreview(); });
})();
</script>
