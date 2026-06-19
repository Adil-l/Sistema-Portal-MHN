<?php
require_once __DIR__ . '/../config/db.php';

$response = apiGetJson('/portal/gallery');
$images = array_filter(
    (is_array($response['data'] ?? null) ? $response['data'] : (is_array($response) && array_is_list($response) ? $response : [])),
    'is_array'
);

function groupGalleryAlbums(array $items): array
{
    $albums = [];

    foreach ($items as $item) {
        $label = trim((string) ($item['album_title'] ?? $item['title'] ?? 'Álbum'));
        if ($label === '') {
            $label = 'Álbum';
        }

        $key = function_exists('mb_strtolower') ? mb_strtolower($label) : strtolower($label);

        if (!isset($albums[$key])) {
            $albums[$key] = [
                'key' => $key,
                'title' => $label,
                'visibility' => $item['visibility'] ?? 'public',
                'updated_at' => $item['updated_at'] ?? $item['created_at'] ?? null,
                'items' => [],
            ];
        }

        $albums[$key]['items'][] = $item;

        $candidate = $item['updated_at'] ?? $item['created_at'] ?? null;
        if ($candidate) {
            $current = $albums[$key]['updated_at'] ?? null;
            if (!$current || strtotime((string) $candidate) > strtotime((string) $current)) {
                $albums[$key]['updated_at'] = $candidate;
            }
        }
    }

    return array_values($albums);
}

function galleryAlbumTile(array $item, string $fallback = 'Imagem'): string
{
    $src = $item['image_url'] ?? imagePlaceholderUrl();
    $title = $item['title'] ?? $item['album_title'] ?? $fallback;

    return '
        <div class="album-thumb">
            <img src="' . e($src) . '" alt="' . e($title) . '" onerror="this.onerror=null;this.src=\'' . e(imagePlaceholderUrl()) . '\'">
        </div>';
}

function galleryAlbumPreview(array $album): string
{
    $items = array_slice($album['items'] ?? [], 0, 4);
    $count = count($items);

    if ($count === 0) {
        return '<div class="album-preview album-preview-empty"><div class="album-thumb"><img src="' . e(imagePlaceholderUrl()) . '" alt="Sem imagem"></div></div>';
    }

    $html = '';

    if ($count === 1) {
        $html = galleryAlbumTile($items[0]);
    } elseif ($count === 2) {
        foreach ($items as $item) {
            $html .= galleryAlbumTile($item);
        }
    } elseif ($count === 3) {
        $html .= '<div class="album-thumb album-thumb-span">';
        $html .= '<img src="' . e($items[0]['image_url'] ?? imagePlaceholderUrl()) . '" alt="' . e($items[0]['title'] ?? 'Imagem') . '" onerror="this.onerror=null;this.src=\'' . e(imagePlaceholderUrl()) . '\'">';
        $html .= '</div>';
        $html .= galleryAlbumTile($items[1]);
        $html .= galleryAlbumTile($items[2]);
    } else {
        foreach ($items as $item) {
            $html .= galleryAlbumTile($item);
        }
    }

    return '<div class="album-preview album-preview-count-' . $count . '">' . $html . '</div>';
}

$albums = groupGalleryAlbums($images);
?>

<style>
  .album-preview {
    display: grid;
    gap: .45rem;
    min-height: 15rem;
  }
  .album-preview-count-1 {
    grid-template-columns: 1fr;
    grid-template-rows: 1fr;
  }
  .album-preview-count-2 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    grid-template-rows: 1fr;
  }
  .album-preview-count-3,
  .album-preview-count-4 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    grid-template-rows: repeat(2, minmax(0, 1fr));
  }
  .album-preview .album-thumb {
    position: relative;
    overflow: hidden;
    border-radius: 1rem;
    background: rgba(15, 23, 42, .08);
    min-height: 7rem;
  }
  .album-preview .album-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .album-preview .album-thumb::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,.16), transparent 62%);
  }
  .album-preview-count-3 .album-thumb-span {
    grid-row: span 2;
  }
  .album-card {
    transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
  }
  .album-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 45px -18px rgba(0,0,0,.22);
  }
  .gallery-album-viewer {
    position: relative;
    border-radius: 1.5rem;
    overflow: hidden;
    border: 1px solid rgba(100, 116, 139, .24);
    background: hsl(160, 60%, 13%);
  }
  .gallery-album-main {
    position: relative;
    aspect-ratio: 16 / 9;
    width: 100%;
    background: hsl(160, 60%, 11%);
  }
  .gallery-album-main button {
    width: 100%;
    height: 100%;
    display: block;
    border: 0;
    padding: 0;
    background: transparent;
  }
  .gallery-album-main img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  .gallery-album-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    z-index: 3;
    width: 2.75rem;
    height: 2.75rem;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(255,255,255,.16);
    background: rgba(0,0,0,.42);
    color: #fff;
    transition: all .2s ease;
  }
  .gallery-album-arrow:hover {
    background: rgba(0,0,0,.64);
    transform: translateY(-50%) scale(1.04);
  }
  .gallery-album-arrow:disabled {
    opacity: .35;
    cursor: not-allowed;
    transform: translateY(-50%);
  }
  .gallery-album-arrow.left { left: 1rem; }
  .gallery-album-arrow.right { right: 1rem; }
  .gallery-album-counter {
    position: absolute;
    left: 50%;
    bottom: 1rem;
    transform: translateX(-50%);
    z-index: 3;
    border-radius: 999px;
    padding: .4rem .8rem;
    background: rgba(0,0,0,.55);
    color: #fff;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
  }
  .gallery-album-caption {
    color: #94a3b8;
    font-size: .9rem;
  }
  .gallery-album-thumbs {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(92px, 1fr));
    gap: .75rem;
  }
  .gallery-album-thumb {
    aspect-ratio: 1 / 1;
    overflow: hidden;
    border-radius: 1rem;
    border: 1px solid rgba(100, 116, 139, .2);
    background: rgba(15,23,42,.75);
    opacity: .75;
    transition: all .2s ease;
  }
  .gallery-album-thumb:hover {
    opacity: 1;
    transform: translateY(-2px);
  }
  .gallery-album-thumb.active {
    outline: 2px solid hsl(var(--gold));
    opacity: 1;
  }
  .gallery-album-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }
  #gallery-album-modal {
    display: none;
  }
  #gallery-album-modal.active {
    display: flex;
  }
</style>

<section class="relative pt-32 pb-20 overflow-hidden">
  <div class="absolute inset-0">
    <img src="BioBanco.jpg" alt="Natureza" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='<?= e(imagePlaceholderUrl()) ?>'">
    <div class="absolute inset-0 bg-gradient-to-br from-green-dark/95 via-green-dark/90 to-green-mid/85"></div>
  </div>
  <div class="absolute inset-0 opacity-10">
    <div class="absolute top-10 right-20 w-64 h-64 border border-gold rounded-full"></div>
  </div>
  <div class="container mx-auto px-4 relative z-10">
    <div class="max-w-4xl mx-auto text-center">
      <div class="reveal inline-flex items-center gap-2 mb-4">
        <div class="h-px w-8 bg-gold"></div>
        <span class="text-sm font-medium tracking-widest uppercase text-gold">Visual</span>
        <div class="h-px w-8 bg-gold"></div>
      </div>
      <h1 class="reveal delay-1 font-display text-4xl md:text-5xl lg:text-6xl font-bold text-white mb-6">Galeria</h1>
      <p class="reveal delay-2 text-white/80 text-lg max-w-2xl mx-auto">Fotografias científicas, imagens do laboratório e álbuns do Biobanco organizados em grupos com leitura mais clara.</p>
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
    <?php if (empty($albums)): ?>
    <div class="text-center py-20">
      <i data-lucide="image" class="w-16 h-16 text-gold mx-auto mb-4"></i>
      <p class="text-muted-foreground text-lg">Nenhuma imagem publicada de momento.</p>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 max-w-7xl mx-auto">
      <?php foreach ($albums as $album): ?>
      <?php
        $count = count($album['items']);
        $latest = $album['updated_at'] ? formatDatePT((string) $album['updated_at']) : 'Sem data';
        $visibility = ($album['visibility'] ?? 'public') === 'public' ? 'Público' : 'Privado';
      ?>
      <article class="album-card bg-card border border-border rounded-3xl overflow-hidden shadow-sm cursor-pointer reveal"
        data-album-key="<?= e($album['key']) ?>"
        role="button"
        tabindex="0"
        aria-label="Abrir álbum: <?= e($album['title']) ?>">
        <div class="relative p-3">
          <?= galleryAlbumPreview($album) ?>
          <div class="absolute inset-x-6 bottom-6 flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-black/75 text-white text-[10px] font-bold px-3 py-1.5 backdrop-blur">
              <i data-lucide="images" class="w-3 h-3"></i>
              <?= $count === 1 ? '1 imagem' : $count . ' imagens' ?>
            </span>
            <span class="inline-flex items-center gap-1.5 rounded-full <?= $visibility === 'Público' ? 'bg-green-mid/85' : 'bg-slate-700/85' ?> text-white text-[10px] font-bold px-3 py-1.5 backdrop-blur">
              <?= e($visibility) ?>
            </span>
          </div>
        </div>
        <div class="px-4 pb-4">
          <p class="text-[10px] uppercase tracking-[0.22em] text-muted-foreground font-bold">Álbum</p>
          <h3 class="font-display text-xl font-bold text-foreground mt-1 truncate"><?= e($album['title']) ?></h3>
          <p class="text-sm text-muted-foreground mt-2"><?= $count === 1 ? '1 imagem' : $count . ' imagens' ?> · Atualizado em <?= e($latest) ?></p>
          <span class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-green-dark">
            Ver álbum <i data-lucide="arrow-right" class="w-4 h-4 text-gold"></i>
          </span>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<div id="gallery-album-modal" class="fixed inset-0 z-[60] hidden items-center justify-center p-4 bg-black/80 backdrop-blur-sm">
  <div class="bg-card border border-border rounded-3xl shadow-2xl w-full max-w-6xl max-h-[92vh] overflow-hidden flex flex-col">
    <div class="p-5 md:p-6 border-b border-border flex items-start justify-between gap-4">
      <div>
        <p class="text-[10px] uppercase tracking-[0.24em] text-green-mid font-bold">Álbum</p>
        <h3 id="gallery-album-modal-title" class="font-display text-2xl md:text-3xl font-bold text-foreground mt-1"></h3>
        <p id="gallery-album-modal-meta" class="text-sm text-muted-foreground mt-1"></p>
      </div>
      <button type="button" onclick="closeGalleryAlbumModal()" class="text-muted-foreground hover:text-foreground transition" aria-label="Fechar álbum">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>
    <div class="p-5 md:p-6 overflow-y-auto">
      <div class="gallery-album-viewer">
        <div class="gallery-album-main">
          <button type="button" id="gallery-album-open-image" aria-label="Abrir imagem em tamanho maior">
            <img id="gallery-album-current-image" src="<?= e(imagePlaceholderUrl()) ?>" alt="Imagem do álbum">
          </button>
        </div>
        <button type="button" id="gallery-album-prev" class="gallery-album-arrow left" aria-label="Imagem anterior">
          <i data-lucide="chevron-left" class="w-5 h-5"></i>
        </button>
        <button type="button" id="gallery-album-next" class="gallery-album-arrow right" aria-label="Próxima imagem">
          <i data-lucide="chevron-right" class="w-5 h-5"></i>
        </button>
        <div id="gallery-album-counter" class="gallery-album-counter">1 / 1</div>
      </div>
      <p id="gallery-album-caption" class="gallery-album-caption mt-4"></p>
      <div id="gallery-album-thumbs" class="gallery-album-thumbs mt-5"></div>
    </div>
  </div>
</div>

<script>
const GALLERY_ALBUMS = <?= json_encode($albums, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
const GALLERY_PLACEHOLDER = <?= json_encode(imagePlaceholderUrl()) ?>;
const GALLERY_STATE = { album: null, index: 0 };

function escapeHtml(value) {
  return String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}

function formatDatePt(value) {
  if (!value) return 'Sem data';
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return 'Sem data';
  return date.toLocaleDateString('pt-PT', {
    day: '2-digit',
    month: 'long',
    year: 'numeric',
  });
}

function openGalleryAlbum(key) {
  const album = GALLERY_ALBUMS.find(item => item.key === key);
  if (!album) return;

  const title = document.getElementById('gallery-album-modal-title');
  const meta = document.getElementById('gallery-album-modal-meta');

  GALLERY_STATE.album = album;
  GALLERY_STATE.index = 0;
  title.textContent = album.title || 'Álbum';
  meta.textContent = `${album.items.length} imagem(ns) · ${album.visibility === 'public' ? 'Público' : 'Privado'} · ${album.updated_at ? 'Actualizado em ' + formatDatePt(album.updated_at) : 'Sem data'}`;

  renderGalleryAlbumViewer();

  const modal = document.getElementById('gallery-album-modal');
  modal.classList.remove('hidden');
  modal.classList.add('active');
  lucide.createIcons();
}

function closeGalleryAlbumModal() {
  const modal = document.getElementById('gallery-album-modal');
  modal.classList.add('hidden');
  modal.classList.remove('active');
  document.getElementById('gallery-album-current-image').src = GALLERY_PLACEHOLDER;
  document.getElementById('gallery-album-caption').textContent = '';
  document.getElementById('gallery-album-thumbs').innerHTML = '';
  document.getElementById('gallery-album-counter').textContent = '1 / 1';
  GALLERY_STATE.album = null;
  GALLERY_STATE.index = 0;
}

function renderGalleryAlbumViewer() {
  const album = GALLERY_STATE.album;
  if (!album || !album.items.length) return;

  const total = album.items.length;
  const item = album.items[GALLERY_STATE.index];
  const currentSrc = item.image_url || item.image || item.image_path || GALLERY_PLACEHOLDER;
  const currentTitle = item.title || album.title || 'Imagem';

  const image = document.getElementById('gallery-album-current-image');
  const caption = document.getElementById('gallery-album-caption');
  const counter = document.getElementById('gallery-album-counter');
  const prevBtn = document.getElementById('gallery-album-prev');
  const nextBtn = document.getElementById('gallery-album-next');
  const openBtn = document.getElementById('gallery-album-open-image');
  const thumbs = document.getElementById('gallery-album-thumbs');

  image.src = currentSrc;
  image.alt = currentTitle;
  caption.textContent = currentTitle;
  counter.textContent = `${GALLERY_STATE.index + 1} / ${total}`;
  prevBtn.disabled = total <= 1;
  nextBtn.disabled = total <= 1;
  openBtn.onclick = () => {
    document.getElementById('lightbox-img').src = currentSrc;
    document.getElementById('lightbox-caption').textContent = currentTitle;
    document.getElementById('lightbox').classList.add('active');
  };
  prevBtn.onclick = () => changeGalleryAlbum(-1);
  nextBtn.onclick = () => changeGalleryAlbum(1);

  thumbs.innerHTML = album.items.map((thumb, index) => {
    const src = thumb.image_url || thumb.image || thumb.image_path || GALLERY_PLACEHOLDER;
    const title = thumb.title || album.title || 'Imagem';
    const active = index === GALLERY_STATE.index ? 'active' : '';
    return `
      <button type="button" class="gallery-album-thumb ${active}" data-index="${index}" aria-label="Ver imagem ${index + 1}: ${escapeHtml(title)}">
        <img src="${escapeHtml(src)}" alt="${escapeHtml(title)}" onerror="this.onerror=null;this.src='${GALLERY_PLACEHOLDER}'">
      </button>`;
  }).join('');

  thumbs.querySelectorAll('[data-index]').forEach(btn => {
    btn.addEventListener('click', () => setGalleryAlbumIndex(parseInt(btn.dataset.index, 10)));
  });
  lucide.createIcons();
}

function setGalleryAlbumIndex(index) {
  const album = GALLERY_STATE.album;
  if (!album || !album.items.length) return;

  const total = album.items.length;
  const normalized = ((index % total) + total) % total;
  GALLERY_STATE.index = normalized;
  renderGalleryAlbumViewer();
}

function changeGalleryAlbum(step) {
  setGalleryAlbumIndex(GALLERY_STATE.index + step);
}

document.querySelectorAll('.album-card[data-album-key]').forEach(card => {
  card.addEventListener('click', () => openGalleryAlbum(card.dataset.albumKey));
  card.addEventListener('keydown', e => {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      openGalleryAlbum(card.dataset.albumKey);
    }
  });
});

document.getElementById('gallery-album-modal')?.addEventListener('click', function (e) {
  if (e.target === this) closeGalleryAlbumModal();
});

if (!window.__biobancoGalleryAlbumEscapeBound) {
  window.__biobancoGalleryAlbumEscapeBound = true;
  document.addEventListener('keydown', function (e) {
    const modal = document.getElementById('gallery-album-modal');
    if (!modal || modal.classList.contains('hidden')) return;
    if (e.key === 'Escape') closeGalleryAlbumModal();
    if (e.key === 'ArrowLeft') changeGalleryAlbum(-1);
    if (e.key === 'ArrowRight') changeGalleryAlbum(1);
  });
}
</script>
