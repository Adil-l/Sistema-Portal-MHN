<?php
require_once __DIR__ . '/../config/db.php';

$response = apiGetJson('/portal/samples', ['limit' => 6, 'offset' => 0]);
$data = is_array($response['data'] ?? null) ? $response['data'] : [];
$samples = $data['items'] ?? [];
$totalPublished = (int) ($data['total'] ?? 0);
$geoData = $data['geography'] ?? [];
$fallback = imagePlaceholderUrl();

function renderSampleCard(array $s, string $fallback, string $delay = ''): string {
    $imgSrc = $s['image_url'] ?? $fallback;
    $d = $delay ? " $delay" : '';
    $date = formatDatePT((string) ($s['collected_at'] ?? ''));
    $sex = e((string) ($s['sex'] ?? '—'));
    $age = e((string) ($s['age'] ?? '—'));
    $id = (int) ($s['id'] ?? 0);
    $species = e((string) ($s['species'] ?? 'Amostra'));
    $labCode = e((string) ($s['lab_code'] ?? '—'));
    
    return '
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
            <span class="px-3 py-1 bg-gold/10 text-gold text-xs font-medium rounded-full">' . e((string) ($s['sample_type'] ?? '—')) . '</span>
          </div>
          <div class="space-y-2 text-sm text-muted-foreground mb-6">
            <div class="flex items-center gap-2">
              <i data-lucide="tag" class="h-4 w-4 text-green-mid shrink-0"></i>
              <span><span class="font-medium text-green-dark">Cod:</span> ' . e((string) ($s['field_code'] ?? '—')) . '</span>
            </div>
            <div class="flex items-center gap-2">
              <i data-lucide="flask-conical" class="h-4 w-4 text-green-mid shrink-0"></i>
              <span>' . e((string) ($s['sample_type'] ?? '—')) . '</span>
            </div>
            <div class="flex items-center gap-2">
              <i data-lucide="calendar" class="h-4 w-4 text-green-mid shrink-0"></i>
              <span>' . $date . '</span>
            </div>
            <div class="flex items-center gap-2">
              <i data-lucide="droplets" class="h-4 w-4 text-green-mid shrink-0"></i>
              <span>' . $sex . ' · ' . $age . '</span>
            </div>
            <div class="flex items-center gap-2">
              <i data-lucide="map-pin" class="h-4 w-4 text-green-mid shrink-0"></i>
              <span>' . e((string) ($s['origin'] ?? '—')) . '</span>
            </div>
          </div>
        </div>
      </div>';
}
?>

<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="BioBanco.jpg" alt="Fauna" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= e(imagePlaceholderUrl()) ?>'">
    <div class="absolute inset-0 bg-gradient-to-br from-green-dark/95 via-green-dark/90 to-green-mid/85"></div>
  </div>
  <div class="absolute inset-0 opacity-10">
    <div class="absolute top-10 right-20 w-64 h-64 border border-gold rounded-full"></div>
    <div class="absolute bottom-10 left-10 w-48 h-48 border border-gold rounded-full"></div>
  </div>
  <div class="container mx-auto px-4 relative z-10">
    <div class="max-w-4xl mx-auto text-center">
      <div class="reveal inline-flex items-center gap-2 mb-4">
        <div class="h-px w-8 bg-gold"></div>
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Coleções</span>
        <div class="h-px w-8 bg-gold"></div>
      </div>
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Amostras do Biobanco</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Coleção pública alimentada pela API do portal, com origem geográfica e carregamento incremental mais consistente.</p>
    </div>
  </div>
  <div class="absolute bottom-0 left-0 right-0">
    <svg viewBox="0 0 1440 60" fill="none" class="w-full">
      <path d="M0 60L1440 60L1440 30C1440 30 1200 0 720 0C240 0 0 30 0 30L0 60Z" fill="hsl(214, 20%, 96%)"/>
    </svg>
  </div>
</section>

<section class="py-16 bg-background">
  <div class="container mx-auto px-4">

    <!-- Cabeçalho da secção -->
    <div class="reveal flex items-center gap-3 mb-8">
      <div class="w-12 h-12 rounded-lg bg-green-dark flex items-center justify-center">
        <i data-lucide="leaf" class="w-6 h-6 text-gold"></i>
      </div>
      <div>
        <h2 class="font-display text-2xl font-bold text-green-dark">Biodiversidade</h2>
        <p class="text-muted-foreground text-sm">
          Amostras publicadas no biobanco (<?= $totalPublished ?> no total)
        </p>
      </div>
    </div>

    <!-- ═══════════════════════════════════════
         BARRA DE PESQUISA
    ════════════════════════════════════════ -->
    <div class="reveal mb-10">
      <div class="bg-white rounded-2xl shadow-sm border border-border p-4 md:p-5">
        <div class="flex flex-col md:flex-row gap-3">

          <!-- Campo de texto -->
          <div class="relative flex-1">
            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-green-mid">
              <i data-lucide="search" class="w-5 h-5"></i>
            </span>
            <input
              type="text"
              id="search-input"
              placeholder="Pesquisar por espécie, código, origem…"
              class="w-full pl-11 pr-4 py-3 rounded-xl border border-border bg-background text-green-dark placeholder-muted-foreground text-sm focus:outline-none focus:ring-2 focus:ring-green-mid/40 focus:border-green-mid transition"
            >
          </div>

          <!-- Filtro por tipo — enum real da tabela samples -->
          <div class="relative">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-green-mid">
              <i data-lucide="flask-conical" class="w-4 h-4"></i>
            </span>
            <select
              id="search-type"
              class="pl-9 pr-8 py-3 rounded-xl border border-border bg-background text-green-dark text-sm focus:outline-none focus:ring-2 focus:ring-green-mid/40 focus:border-green-mid transition appearance-none cursor-pointer min-w-[160px]"
            >
              <option value="">Todos os tipos</option>
              <option value="Sangue">Sangue</option>
              <option value="Tecido">Tecido</option>
              <option value="Fezes">Fezes</option>
              <option value="Pelo">Pelo</option>
              <option value="Ecto">Ecto</option>
              <option value="Outro">Outro</option>
            </select>
            <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-muted-foreground">
              <i data-lucide="chevron-down" class="w-4 h-4"></i>
            </span>
          </div>

          <!-- Botão Pesquisar -->
          <button
            id="search-btn"
            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-green-dark text-white font-semibold rounded-xl hover:bg-green-mid transition-colors shrink-0"
          >
            <i data-lucide="search" class="w-5 h-5"></i>
            <span id="search-btn-text">Pesquisar</span>
          </button>

          <!-- Botão Limpar (oculto por defeito) -->
          <button
            id="clear-btn"
            class="hidden items-center justify-center gap-2 px-5 py-3 border border-border text-muted-foreground font-medium rounded-xl hover:border-green-mid hover:text-green-mid transition-colors shrink-0"
          >
            <i data-lucide="x" class="w-4 h-4"></i>
            Limpar
          </button>

        </div>

        <!-- Linha de estado da pesquisa -->
        <div id="search-status" class="hidden mt-3 items-center gap-2 text-sm text-muted-foreground">
          <i data-lucide="info" class="w-4 h-4 text-green-mid shrink-0"></i>
          <span id="search-status-text"></span>
        </div>

      </div>
    </div>

    <!-- Estado sem resultados (oculto por defeito) -->
    <div id="no-results" class="hidden text-center py-20">
      <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gold/10 mb-5">
        <i data-lucide="search-x" class="w-10 h-10 text-gold"></i>
      </div>
      <h3 class="font-display text-xl font-semibold text-green-dark mb-2">Sem resultados</h3>
      <p class="text-muted-foreground text-sm max-w-sm mx-auto">
        Nenhuma amostra corresponde à pesquisa. Tente outros termos.
      </p>
    </div>

    <!-- Grid de amostras -->
    <?php if (empty($samples)): ?>
    <div class="text-center py-20">
      <i data-lucide="flask-conical" class="w-16 h-16 text-gold mx-auto mb-4"></i>
      <p class="text-muted-foreground text-lg">Nenhuma amostra publicada de momento.</p>
    </div>
    <?php else: ?>

    <div id="samples-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <?php foreach ($samples as $i => $s): echo renderSampleCard($s, $fallback, 'delay-' . min($i + 1, 6)); endforeach; ?>
    </div>

    <?php if ($totalPublished > 6): ?>
    <div class="text-center mt-10" id="load-more-wrap">
      <button id="load-more-btn" data-offset="6" data-total="<?= $totalPublished ?>"
        class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white font-medium rounded-lg hover:bg-green-mid transition-colors">
        <i data-lucide="plus" class="w-5 h-5"></i>
        Ver Mais Amostras
      </button>
      <p class="text-sm text-muted-foreground mt-2" id="load-count">
        Mostrando <?= min(6, $totalPublished) ?> de <?= $totalPublished ?>
      </p>
    </div>
    <?php endif; ?>

    <?php endif; ?>
  </div>
</section>

<!-- Secção de Geografia -->
<section class="py-16 bg-white">
  <div class="container mx-auto px-4">
    <div class="reveal flex items-center gap-3 mb-10">
      <div class="w-12 h-12 rounded-lg bg-green-dark flex items-center justify-center">
        <i data-lucide="map" class="w-6 h-6 text-gold"></i>
      </div>
      <div>
        <h2 class="font-display text-2xl font-bold text-green-dark">Geografia</h2>
        <p class="text-muted-foreground text-sm">Origem das amostras publicadas por região</p>
      </div>
    </div>

    <?php if (empty($geoData)): ?>
    <p class="text-muted-foreground text-center py-8">Nenhum dado geográfico disponível.</p>
    <?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <?php foreach ($geoData as $i => $geo): ?>
      <div class="reveal delay-<?= min($i + 1, 8) ?> card-hover flex items-start gap-3 bg-beige rounded-lg p-5">
        <div class="w-10 h-10 rounded-full bg-gold/10 flex items-center justify-center shrink-0">
          <i data-lucide="map-pin" class="w-5 h-5 text-gold"></i>
        </div>
        <div>
          <h4 class="font-semibold text-green-dark"><?= e((string) ($geo['origin'] ?? 'Origem')) ?></h4>
          <p class="text-sm font-medium text-gold mt-2"><?= (int) ($geo['total'] ?? 0) ?>+ amostras</p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<script>
(function () {
  /* ── Referências DOM ── */
  var grid        = document.getElementById('samples-grid');
  var noResults   = document.getElementById('no-results');
  var loadWrap    = document.getElementById('load-more-wrap');
  var loadBtn     = document.getElementById('load-more-btn');
  var loadCount   = document.getElementById('load-count');
  var searchBtn   = document.getElementById('search-btn');
  var clearBtn    = document.getElementById('clear-btn');
  var searchInput = document.getElementById('search-input');
  var searchType  = document.getElementById('search-type');
  var statusBar   = document.getElementById('search-status');
  var statusText  = document.getElementById('search-status-text');

  var isSearchActive = false;

  /* ── Helpers SVG inline (sem depender de lucide) ── */
  function svgSpin(cls) {
    return '<svg class="animate-spin ' + cls + '" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">'
      + '<circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>'
      + '<path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>'
      + '</svg>';
  }
  function svgPlus() {
    return '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"'
      + ' stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="w-5 h-5">'
      + '<line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>';
  }

  /* ── Estado do botão pesquisar ── */
  function setSearchLoading(on) {
    searchBtn.disabled = on;
    if (on) {
      searchBtn.innerHTML = svgSpin('w-5 h-5') + '<span>A pesquisar…</span>';
    } else {
      searchBtn.innerHTML = '<i data-lucide="search" class="w-5 h-5"></i><span id="search-btn-text">Pesquisar</span>';
      if (typeof lucide !== 'undefined') lucide.createIcons();
    }
  }

  /* ── Barra de estado ── */
  function showStatus(msg) {
    statusText.textContent = msg;
    statusBar.classList.remove('hidden');
    statusBar.classList.add('flex');
  }
  function hideStatus() {
    statusBar.classList.add('hidden');
    statusBar.classList.remove('flex');
  }

  /* ── Após inserir novos cards ── */
  function afterRender() {
    if (typeof initRevealObserver === 'function') initRevealObserver();
    if (typeof lucide !== 'undefined') lucide.createIcons();
  }

  /* ════════════════════════════════════════
     PESQUISA AJAX → api/samples_search.php
  ════════════════════════════════════════ */
  function doSearch() {
    var q    = searchInput.value.trim();
    var type = searchType.value;

    if (!q && !type) {
      clearSearch();
      return;
    }

    isSearchActive = true;
    setSearchLoading(true);
    hideStatus();
    noResults.classList.add('hidden');

    /* Oculta "Ver Mais" durante pesquisa */
    if (loadWrap) loadWrap.style.display = 'none';

    /* Mostra botão limpar */
    clearBtn.classList.remove('hidden');
    clearBtn.classList.add('inline-flex');

    /* Monta URL */
    var qs = [];
    if (q)    qs.push('q='    + encodeURIComponent(q));
    if (type) qs.push('type=' + encodeURIComponent(type));

    fetch('api/samples_search.php?' + qs.join('&'))
      .then(function (r) {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
      })
      .then(function (data) {
        var html  = data.html  || '';
        var total = parseInt(data.total || 0, 10);

        /* Limpa grid actual */
        if (grid) grid.innerHTML = '';

        if (total === 0 || !html.trim()) {
          if (grid) grid.classList.add('hidden');
          noResults.classList.remove('hidden');
        } else {
          noResults.classList.add('hidden');
          if (grid) grid.classList.remove('hidden');

          var tmp = document.createElement('div');
          tmp.innerHTML = html;
          tmp.querySelectorAll('.species-card').forEach(function (card) {
            grid.appendChild(card);
          });

          var label = [];
          if (q)    label.push('"' + q + '"');
          if (type) label.push('tipo: ' + type);
          showStatus(
            'Encontrada' + (total === 1 ? '' : 's') + ' ' + total
            + ' amostra' + (total === 1 ? '' : 's')
            + ' para ' + label.join(' · ')
          );
        }

        afterRender();
      })
      .catch(function (err) {
        console.error('Pesquisa AJAX:', err);
        showStatus('Erro ao comunicar com o servidor. Tente novamente.');
      })
      .finally(function () {
        setSearchLoading(false);
      });
  }

  /* ════════════════════════════════════════
     LIMPAR PESQUISA
  ════════════════════════════════════════ */
  function clearSearch() {
    isSearchActive = false;
    searchInput.value = '';
    searchType.value  = '';

    clearBtn.classList.add('hidden');
    clearBtn.classList.remove('inline-flex');
    hideStatus();
    noResults.classList.add('hidden');

    if (grid) grid.classList.remove('hidden');
    if (loadWrap) loadWrap.style.display = '';

    window.location.reload();
  }

  /* ════════════════════════════════════════
     VER MAIS (apenas quando não há pesquisa)
  ════════════════════════════════════════ */
  if (loadBtn) {
    loadBtn.addEventListener('click', function () {
      if (isSearchActive) return;

      var offset = parseInt(loadBtn.dataset.offset, 10);
      var total  = parseInt(loadBtn.dataset.total,  10);

      loadBtn.disabled = true;
      loadBtn.innerHTML = svgSpin('h-5 w-5') + ' A carregar...';

      fetch('api/samples_load.php?offset=' + offset)
        .then(function (r) { return r.text(); })
        .then(function (html) {
          var tmp = document.createElement('div');
          tmp.innerHTML = html;
          tmp.querySelectorAll('.species-card').forEach(function (card) {
            grid.appendChild(card);
          });

          var newOffset = offset + 6;
          loadBtn.dataset.offset = String(newOffset);

          if (newOffset >= total) {
            loadWrap.remove();
          } else {
            loadBtn.disabled = false;
            loadBtn.innerHTML = svgPlus() + ' Ver Mais Amostras';
            if (loadCount) loadCount.textContent = 'Mostrando ' + Math.min(newOffset, total) + ' de ' + total;
          }

          afterRender();
        })
        .catch(function (err) {
          console.error(err);
          loadBtn.disabled = false;
          loadBtn.innerHTML = svgPlus() + ' Ver Mais Amostras';
        });
    });
  }

  /* ════════════════════════════════════════
     EVENTOS
  ════════════════════════════════════════ */

  /* Clique no botão pesquisar */
  searchBtn.addEventListener('click', doSearch);

  /* Clique no botão limpar */
  clearBtn.addEventListener('click', clearSearch);

  /* Enter no input de texto */
  searchInput.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') doSearch();
  });

  /* Troca de tipo activa pesquisa automaticamente (se já houver texto ou tipo anterior) */
  searchType.addEventListener('change', function () {
    if (isSearchActive || searchInput.value.trim()) doSearch();
  });

  /* Apagar todo o texto limpa a pesquisa */
  searchInput.addEventListener('input', function () {
    if (this.value === '' && !searchType.value && isSearchActive) {
      clearSearch();
    }
  });

})();
</script>