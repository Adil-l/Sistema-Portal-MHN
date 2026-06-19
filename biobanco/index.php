<?php

if (PHP_SAPI === 'cli-server') {
  $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
  $candidate = __DIR__ . $requestPath;

  if ($requestPath !== '/' && is_file($candidate)) {
    return false;
  }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Biobanco — Museu Nacional de História Natural de Moçambique</title>
  <meta name="description" content="Preservando amostras biológicas para pesquisa científica e conservação da biodiversidade de Moçambique." />

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="js/lucide.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
            display: ['Inter', 'sans-serif'],
          },
          colors: {
            gold: 'hsl(37, 45%, 60%)',
            beige: 'hsl(214, 16%, 93%)',
            'green-dark': 'hsl(160, 60%, 15%)',
            'green-mid': 'hsl(160, 45%, 28%)',
            primary: { DEFAULT: 'hsl(160, 60%, 15%)', foreground: 'hsl(0, 0%, 100%)' },
            secondary: { DEFAULT: 'hsl(160, 45%, 28%)', foreground: 'hsl(0, 0%, 100%)' },
            background: 'hsl(214, 20%, 96%)',
            foreground: 'hsl(160, 60%, 15%)',
            muted: { DEFAULT: 'hsl(214, 16%, 91%)', foreground: 'hsl(200, 8%, 38%)' },
            card: { DEFAULT: 'hsl(0, 0%, 100%)', foreground: 'hsl(160, 60%, 15%)' },
            border: 'hsl(214, 15%, 86%)',
          },
        },
      },
    }
  </script>

  <style>
    :root {
      --gold: 37, 45%, 60%;
      --beige: 214, 20%, 96%;
      --green-dark: 160, 60%, 15%;
      --green-mid: 160, 45%, 28%;
    }
    * { scroll-behavior: smooth; }
    body { font-family: 'Inter', sans-serif; background-color: hsl(var(--beige)); color: hsl(var(--green-dark)); }
    h1,h2,h3,h4,h5,h6 { font-family: 'Inter', sans-serif; }
    .font-display { font-family: 'Inter', sans-serif; }
    #main-content { opacity: 1; transition: opacity 0.3s ease; }
    #main-content.loading { opacity: 0; }
    .page-loader {
      position: fixed; inset: 0; background: hsl(var(--beige));
      display: flex; align-items: center; justify-content: center;
      z-index: 100; opacity: 0; pointer-events: none; transition: opacity 0.3s ease;
    }
    .page-loader.active { opacity: 1; pointer-events: auto; }
    .spinner {
      width: 50px; height: 50px;
      border: 3px solid hsla(37, 45%, 60%, 0.2);
      border-top-color: hsl(var(--gold));
      border-radius: 50%; animation: spin 1s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    .reveal { opacity: 0; transform: translateY(30px); transition: opacity 0.6s ease-out, transform 0.6s ease-out; }
    .reveal.visible { opacity: 1; transform: translateY(0); }
    .delay-1{transition-delay:.1s}.delay-2{transition-delay:.2s}.delay-3{transition-delay:.3s}
    .delay-4{transition-delay:.4s}.delay-5{transition-delay:.5s}.delay-6{transition-delay:.6s}
    .delay-7{transition-delay:.7s}.delay-8{transition-delay:.08s}
    .hero-gradient { background: linear-gradient(to right, hsla(160,60%,15%,.95), hsla(160,60%,15%,.8), hsla(160,60%,15%,.5)); }
    html { scrollbar-width: thin; scrollbar-color: hsla(160, 20%, 38%, .35) transparent; }
    ::-webkit-scrollbar { width: 10px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: hsla(160, 20%, 38%, .26); border-radius: 999px; border: 3px solid transparent; background-clip: content-box; }
    ::-webkit-scrollbar-thumb:hover { background: hsla(160, 35%, 28%, .5); background-clip: content-box; }
    a:focus-visible, button:focus-visible { outline: 2px solid hsl(var(--gold)); outline-offset: 2px; }
    @media (prefers-reduced-motion: reduce) {
      *,*::before,*::after { animation-duration:.01ms!important; animation-iteration-count:1!important; transition-duration:.01ms!important; }
      .reveal { opacity:1; transform:none; }
    }
    /* Partículas flutuantes removidas — aspeto institucional, sem ruído visual. */
    .particle { display:none; }
    .card-hover { transition: transform .25s ease, box-shadow .25s ease; }
    .card-hover:hover { transform: translateY(-3px); box-shadow: 0 10px 28px -16px rgba(28,38,34,.22); }
    .timeline-line { position:absolute; left:24px; top:0; bottom:0; width:2px; background:hsla(37,45%,60%,.55); }
    @media (min-width:1024px){ .timeline-line{left:50%;transform:translateX(-50%);} }
    /* Padrão radial e glass/blur removidos — superfícies planas. */
    .bg-pattern { background-image: none; }
    .glass { background: rgba(255,255,255,.1); }
    /* Contraste WCAG AA: dourado em TEXTO sobre fundo claro fica mais profundo e legível.
       Sobre fundos escuros (hero, navbar, rodapé) o dourado vivo mantém-se. */
    .bg-background .text-gold,
    .bg-beige .text-gold,
    .bg-white .text-gold,
    .bg-card .text-gold,
    .bg-muted .text-gold {
        color: hsl(40, 64%, 32%);
    }
    .icon-circle { display:inline-flex; align-items:center; justify-content:center; width:56px; height:56px; border-radius:50%; background:hsla(37,45%,60%,.1); }
    .mobile-menu { max-height:0; overflow:hidden; transition:max-height .3s ease-out; }
    .mobile-menu.open { max-height:85vh; overflow-y:auto; }
    .wave-bottom { position:absolute; bottom:0; left:0; right:0; line-height:0; }
    .species-card { position:relative; overflow:hidden; }
    .species-card img { transition: transform .5s ease; }
    .species-card:hover img { transform: scale(1.05); }
    .gallery-item { position:relative; overflow:hidden; border-radius:12px; cursor:pointer; }
    .gallery-item img { transition: transform .5s ease; }
    .gallery-item:hover img { transform: scale(1.1); }
    .gallery-item .overlay {
      position:absolute; inset:0;
      background:linear-gradient(to top, hsla(160,60%,15%,.9), transparent 60%);
      opacity:0; transition:opacity .3s ease;
      display:flex; align-items:flex-end; padding:1.5rem;
    }
    .gallery-item:hover .overlay { opacity:1; }
    .nav-link.active { color: hsl(var(--gold)) !important; }
    /* Navegação por categorias (dropdowns desktop) */
    .nav-cat { position: relative; }
    .nav-dropdown {
      position: absolute; left: 0; top: 100%; min-width: 15rem;
      background: #fff; border: 1px solid hsl(214, 15%, 86%); border-radius: .85rem;
      box-shadow: 0 18px 44px -14px rgba(28, 38, 34, .28);
      padding: .5rem; margin-top: .4rem;
      opacity: 0; visibility: hidden; transform: translateY(6px);
      transition: opacity .18s ease, transform .18s ease, visibility .18s;
      z-index: 60;
    }
    .nav-cat:hover .nav-dropdown, .nav-cat:focus-within .nav-dropdown { opacity: 1; visibility: visible; transform: translateY(0); }
    .nav-dropdown a { display: flex; align-items: center; gap: .6rem; padding: .6rem .75rem; border-radius: .55rem; font-size: .875rem; font-weight: 500; color: hsl(160, 60%, 15%); white-space: nowrap; }
    .nav-dropdown a:hover { background: hsl(214, 20%, 95%); color: hsl(160, 45%, 28%); }
    /* Acordeões do menu mobile */
    #mobile-menu .nav-m-cat > summary { list-style: none; cursor: pointer; }
    #mobile-menu .nav-m-cat > summary::-webkit-details-marker { display: none; }
    #mobile-menu .nav-m-cat[open] .nav-m-chev { transform: rotate(180deg); }
    .nav-m-chev { transition: transform .2s ease; }
    .logo-container { width:48px;height:48px;border-radius:50%;overflow:hidden;background:hsla(37,45%,60%,.14);display:flex;align-items:center;justify-content:center;border:1px solid hsla(37,45%,60%,.45); }
    .logo-container img { width:100%;height:100%;object-fit:cover; }
    /* Lightbox */
    #lightbox { display:none; position:fixed; inset:0; background:rgba(0,0,0,.92); z-index:9999; align-items:center; justify-content:center; }
    #lightbox.active { display:flex; }
    #lightbox img { max-width:90vw; max-height:85vh; border-radius:8px; object-fit:contain; }
    #lightbox-caption { position:absolute; bottom:20px; left:0; right:0; text-align:center; color:#fff; font-size:1rem; font-family:'Inter',sans-serif; }
    #lightbox-close { position:absolute; top:20px; right:24px; color:#fff; font-size:2rem; cursor:pointer; line-height:1; }
    /* Sample card details */
    .sample-detail-row { display:flex; gap:.5rem; align-items:flex-start; font-size:.8rem; color:hsl(var(--green-mid)); }
    .sample-detail-label { font-weight:600; color:hsl(var(--green-dark)); white-space:nowrap; }
    .rich-text {
      color: hsla(var(--green-dark), .86);
      font-size: 1.04rem;
      line-height: 1.9;
    }
    .rich-text > *:first-child { margin-top: 0; }
    .rich-text > *:last-child { margin-bottom: 0; }
    .rich-text p,
    .rich-text ul,
    .rich-text ol,
    .rich-text pre,
    .rich-text blockquote { margin: 0 0 1rem; }
    .rich-text h2,
    .rich-text h3,
    .rich-text h4 {
      margin: 1.8rem 0 .85rem;
      font-family: 'Inter', sans-serif;
      font-weight: 700;
      line-height: 1.2;
      color: hsl(var(--green-dark));
    }
    .rich-text h2 { font-size: clamp(1.55rem, 2vw, 2.1rem); }
    .rich-text h3 { font-size: clamp(1.28rem, 1.6vw, 1.65rem); }
    .rich-text h4 { font-size: clamp(1.12rem, 1.3vw, 1.32rem); }
    .rich-text strong,
    .rich-text b {
      font-weight: 700;
      color: hsl(var(--green-dark));
    }
    .rich-text em,
    .rich-text i {
      font-style: italic;
      color: hsl(var(--green-mid));
    }
    .rich-text u {
      text-decoration-color: hsl(var(--gold));
      text-decoration-thickness: 2px;
      text-underline-offset: 3px;
    }
    .rich-text ul,
    .rich-text ol {
      padding-left: 1.35rem;
    }
    .rich-text ul { list-style: disc; }
    .rich-text ol { list-style: decimal; }
    .rich-text li + li { margin-top: .45rem; }
    .rich-text a {
      color: hsl(var(--gold));
      font-weight: 600;
      text-decoration: underline;
      text-underline-offset: 3px;
    }
    .rich-text blockquote {
      padding: 1rem 1.15rem;
      border-left: 4px solid hsl(var(--gold));
      border-radius: 0 1rem 1rem 0;
      background: rgba(255, 255, 255, 0.72);
      color: hsla(var(--green-dark), .84);
      font-weight: 600;
    }
    .rich-text code {
      padding: .15rem .35rem;
      border-radius: .45rem;
      background: rgba(20, 83, 45, .08);
      color: hsl(var(--green-dark));
      font-size: .92em;
    }
    .rich-text pre {
      padding: 1rem 1.1rem;
      border-radius: 1rem;
      background: hsl(var(--green-dark));
      color: white;
      overflow-x: auto;
    }
    .rich-text pre code {
      padding: 0;
      background: transparent;
      color: inherit;
    }
    .rich-text--compact {
      font-size: .96rem;
      line-height: 1.75;
    }
    .rich-text--compact h2,
    .rich-text--compact h3,
    .rich-text--compact h4 {
      margin-top: 1.25rem;
      margin-bottom: .65rem;
    }
    .news-balanced-title {
      text-wrap: balance;
      word-break: normal;
      overflow-wrap: break-word;
      hyphens: none;
    }
    .news-title-responsive {
      font-size: clamp(var(--news-title-min, 2rem), 5vw, var(--news-title-max, 3rem));
    }
    .news-summary-responsive {
      font-size: clamp(var(--news-summary-min, 1.2rem), 2.8vw, var(--news-summary-max, 1.75rem));
    }
    .news-body-responsive {
      font-size: clamp(var(--news-body-min, 1rem), 1.35vw, var(--news-body-max, 1.15rem));
    }
    .news-editorial-summary-panel {
      padding: 1.1rem 1.2rem;
      border-radius: 0;
      background: #f1f5f9;
      border: 1px solid rgba(203, 213, 225, 0.92);
    }
    .news-editorial-summary-text {
      margin: 0;
      padding-left: 1rem;
      border-left: 4px solid hsl(var(--gold));
      color: hsl(var(--green-dark));
      font-weight: 600;
      line-height: 1.45;
    }
    .news-card-summary {
      margin: 0;
      padding: .95rem 1rem;
      border-radius: 1.15rem;
      background: #f1f5f9;
      border: 1px solid rgba(226, 232, 240, 0.98);
      color: hsla(var(--green-dark), .82);
      line-height: 1.7;
    }
    .news-card-title-clamp,
    .news-card-summary-clamp {
      display: -webkit-box;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
    .news-card-title-clamp {
      -webkit-line-clamp: 2;
    }
    .news-card-summary-clamp {
      -webkit-line-clamp: 3;
    }
    .news-visual-frame {
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      border-radius: 1.9rem;
      background: transparent;
    }
    .news-visual-frame--cover {
      height: clamp(13rem, 26vw, 21rem);
    }
    .news-visual-frame--inline {
      height: clamp(12rem, 22vw, 18rem);
      max-width: 36rem;
      margin-inline: auto;
    }
    .news-visual-frame img {
      width: 100%;
      height: 100%;
      max-width: 100%;
      max-height: 100%;
      object-fit: cover;
    }
    .news-inline-gallery {
      display: flex;
      flex-wrap: wrap;
      align-items: flex-start;
      justify-content: flex-start;
      gap: .55rem .7rem;
    }
    .rich-text .news-inline-gallery {
      margin: 1.5rem 0 1.75rem;
    }
    .news-inline-gallery--small {
      --news-inline-render-width: min(100%, 30rem);
      --news-inline-max-height: 34rem;
    }
    .news-inline-gallery--medium {
      --news-inline-render-width: min(100%, 36rem);
      --news-inline-max-height: 40rem;
    }
    .news-inline-gallery--large {
      --news-inline-render-width: min(100%, 42rem);
      --news-inline-max-height: 46rem;
    }
    .news-inline-media {
      display: grid;
      gap: .55rem;
      width: auto;
      flex: 0 0 auto;
      margin: 0;
    }
    .news-inline-gallery.is-two .news-inline-media {
      flex: 0 1 calc((100% - .7rem) / 2);
      max-width: calc((100% - .7rem) / 2);
    }
    .news-inline-media img {
      display: block;
      width: var(--news-inline-render-width, min(100%, 36rem));
      height: auto;
      max-width: 100%;
      max-height: var(--news-inline-max-height, 24rem);
      margin: 0;
      object-fit: contain;
      border-radius: 1.5rem;
    }
    .news-inline-caption {
      margin: 0;
      max-width: min(100%, var(--news-inline-render-width, 36rem));
      color: hsla(var(--green-dark), .72);
      font-size: .92rem;
      line-height: 1.6;
    }
    .news-inline-gallery.is-two .news-inline-media img,
    .news-inline-gallery.is-two .news-inline-caption {
      max-width: 100%;
    }
    @media (max-width: 768px) {
      .rich-text {
        font-size: 1rem;
        line-height: 1.8;
      }
      .news-editorial-summary-panel {
        padding: 1rem;
        border-radius: 0;
      }
      .news-card-summary {
        padding: .9rem .95rem;
      }
      .news-visual-frame {
        padding: .7rem;
      }
      .news-inline-gallery--small,
      .news-inline-gallery--medium,
      .news-inline-gallery--large {
        --news-inline-render-width: 100%;
        --news-inline-max-height: 30rem;
      }
      .news-inline-gallery.is-two .news-inline-media {
        flex-basis: 100%;
        max-width: 100%;
      }
      .news-inline-caption {
        font-size: .88rem;
      }
    }
  </style>
</head>
<body class="antialiased">

  <!-- Page Loader -->
  <div id="page-loader" class="page-loader">
    <div class="spinner"></div>
  </div>

  <!-- Lightbox (global) -->
  <div id="lightbox">
    <span id="lightbox-close">&times;</span>
    <div style="text-align:center;">
      <img id="lightbox-img" src="" alt="">
      <p id="lightbox-caption"></p>
    </div>
  </div>

  <!-- Navbar -->
  <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-green-dark shadow-lg transition-transform duration-300">
    <div class="container mx-auto flex items-center justify-between px-4 py-3 lg:py-4">
      <a href="#" data-page="home" class="nav-logo flex items-center gap-3">
        <div class="logo-container">
          <img src="WhatsApp Image 2026-06-16 at 8.41.51 AM.jpeg" alt="Logo Museu Nacional de História Natural" onerror="this.style.display='none'"/>
        </div>
        <div class="flex flex-col">
          <span class="font-display text-lg font-bold leading-tight text-white">Biobanco</span>
          <span class="text-xs text-gold leading-tight">Museu Nacional de História Natural</span>
        </div>
      </a>

      <ul class="hidden lg:flex items-center gap-5">
        <li><a href="#" data-page="home" class="nav-link text-sm font-medium text-white/80 hover:text-gold transition-colors duration-200">Início</a></li>

        <li class="nav-cat">
          <button type="button" class="nav-link inline-flex items-center gap-1 text-sm font-medium text-white/80 hover:text-gold transition-colors duration-200">Sobre Nós <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i></button>
          <div class="nav-dropdown">
            <a href="#" data-page="sobre"><i data-lucide="info" class="w-4 h-4 text-gold"></i> Apresentação</a>
            <a href="#" data-page="staff"><i data-lucide="users" class="w-4 h-4 text-gold"></i> Equipa / Staff</a>
            <a href="#" data-page="curadores"><i data-lucide="user-check" class="w-4 h-4 text-gold"></i> Curadores</a>
            <a href="#" data-page="conselho"><i data-lucide="landmark" class="w-4 h-4 text-gold"></i> Conselho de Investigação</a>
            <a href="#" data-page="investigacao"><i data-lucide="flask-conical" class="w-4 h-4 text-gold"></i> Investigação</a>
          </div>
        </li>

        <li class="nav-cat">
          <button type="button" class="nav-link inline-flex items-center gap-1 text-sm font-medium text-white/80 hover:text-gold transition-colors duration-200">Serviços <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i></button>
          <div class="nav-dropdown">
            <a href="#" data-page="servicos"><i data-lucide="layers" class="w-4 h-4 text-gold"></i> Visão Geral</a>
            <a href="#" data-page="educacao-ambiental"><i data-lucide="sprout" class="w-4 h-4 text-gold"></i> Educação Ambiental</a>
            <a href="#" data-page="visitas-guiadas"><i data-lucide="users" class="w-4 h-4 text-gold"></i> Visitas Guiadas</a>
            <a href="#" data-page="biblioteca"><i data-lucide="library" class="w-4 h-4 text-gold"></i> Biblioteca</a>
            <a href="#" data-page="taxidermia"><i data-lucide="scissors" class="w-4 h-4 text-gold"></i> Taxidermia</a>
            <a href="#" data-page="espacos-eventos"><i data-lucide="party-popper" class="w-4 h-4 text-gold"></i> Espaços para Eventos</a>
          </div>
        </li>

        <li class="nav-cat">
          <button type="button" class="nav-link inline-flex items-center gap-1 text-sm font-medium text-white/80 hover:text-gold transition-colors duration-200">Acervo <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i></button>
          <div class="nav-dropdown">
            <a href="#" data-page="amostras"><i data-lucide="test-tube-2" class="w-4 h-4 text-gold"></i> Amostras</a>
            <a href="#" data-page="galeria"><i data-lucide="images" class="w-4 h-4 text-gold"></i> Galeria</a>
            <a href="#" data-page="artigos"><i data-lucide="file-text" class="w-4 h-4 text-gold"></i> Artigos</a>
          </div>
        </li>

        <li class="nav-cat">
          <button type="button" class="nav-link inline-flex items-center gap-1 text-sm font-medium text-white/80 hover:text-gold transition-colors duration-200">Parceiros <i data-lucide="chevron-down" class="w-3.5 h-3.5"></i></button>
          <div class="nav-dropdown">
            <a href="#" data-page="parceiros"><i data-lucide="handshake" class="w-4 h-4 text-gold"></i> Nossos Parceiros</a>
            <a href="#" data-page="seja-parceiro"><i data-lucide="heart-handshake" class="w-4 h-4 text-gold"></i> Seja Parceiro</a>
          </div>
        </li>

        <li><a href="#" data-page="noticias" class="nav-link text-sm font-medium text-white/80 hover:text-gold transition-colors duration-200">Notícias</a></li>
        <li><a href="#" data-page="contato" class="nav-link text-sm font-medium text-white/80 hover:text-gold transition-colors duration-200">Contato</a></li>
        <li><a href="https://mhnm.uem.mz/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg bg-gold/15 border border-gold/40 px-3 py-1.5 text-sm font-semibold text-gold hover:bg-gold hover:text-green-dark transition-colors"><i data-lucide="external-link" class="w-4 h-4"></i> Site do Museu</a></li>
      </ul>

      <button id="menu-toggle" class="lg:hidden text-white p-2" aria-label="Menu">
        <i data-lucide="menu" class="h-6 w-6 menu-icon"></i>
        <i data-lucide="x"    class="h-6 w-6 close-icon hidden"></i>
      </button>
    </div>

    <div id="mobile-menu" class="mobile-menu lg:hidden bg-green-dark border-t border-green-mid">
      <ul class="flex flex-col px-4 pb-4">
        <li><a href="#" data-page="home" class="nav-link block py-3 text-sm font-medium text-white/80 hover:text-gold transition-colors border-b border-green-mid/30">Início</a></li>

        <li class="border-b border-green-mid/30">
          <details class="nav-m-cat">
            <summary class="flex items-center justify-between py-3 text-sm font-medium text-white/80 hover:text-gold transition-colors">Sobre Nós <i data-lucide="chevron-down" class="nav-m-chev w-4 h-4"></i></summary>
            <div class="pb-2">
              <a href="#" data-page="sobre" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Apresentação</a>
              <a href="#" data-page="staff" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Equipa / Staff</a>
              <a href="#" data-page="curadores" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Curadores</a>
              <a href="#" data-page="conselho" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Conselho de Investigação</a>
              <a href="#" data-page="investigacao" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Investigação</a>
            </div>
          </details>
        </li>

        <li class="border-b border-green-mid/30">
          <details class="nav-m-cat">
            <summary class="flex items-center justify-between py-3 text-sm font-medium text-white/80 hover:text-gold transition-colors">Serviços <i data-lucide="chevron-down" class="nav-m-chev w-4 h-4"></i></summary>
            <div class="pb-2">
              <a href="#" data-page="servicos" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Visão Geral</a>
              <a href="#" data-page="educacao-ambiental" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Educação Ambiental</a>
              <a href="#" data-page="visitas-guiadas" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Visitas Guiadas</a>
              <a href="#" data-page="biblioteca" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Biblioteca</a>
              <a href="#" data-page="taxidermia" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Taxidermia</a>
              <a href="#" data-page="espacos-eventos" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Espaços para Eventos</a>
            </div>
          </details>
        </li>

        <li class="border-b border-green-mid/30">
          <details class="nav-m-cat">
            <summary class="flex items-center justify-between py-3 text-sm font-medium text-white/80 hover:text-gold transition-colors">Acervo <i data-lucide="chevron-down" class="nav-m-chev w-4 h-4"></i></summary>
            <div class="pb-2">
              <a href="#" data-page="amostras" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Amostras</a>
              <a href="#" data-page="galeria" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Galeria</a>
              <a href="#" data-page="artigos" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Artigos</a>
            </div>
          </details>
        </li>

        <li class="border-b border-green-mid/30">
          <details class="nav-m-cat">
            <summary class="flex items-center justify-between py-3 text-sm font-medium text-white/80 hover:text-gold transition-colors">Parceiros <i data-lucide="chevron-down" class="nav-m-chev w-4 h-4"></i></summary>
            <div class="pb-2">
              <a href="#" data-page="parceiros" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Nossos Parceiros</a>
              <a href="#" data-page="seja-parceiro" class="nav-link block py-2.5 pl-4 text-sm text-white/70 hover:text-gold transition-colors">Seja Parceiro</a>
            </div>
          </details>
        </li>

        <li><a href="#" data-page="noticias" class="nav-link block py-3 text-sm font-medium text-white/80 hover:text-gold transition-colors border-b border-green-mid/30">Notícias</a></li>
        <li><a href="#" data-page="contato" class="nav-link block py-3 text-sm font-medium text-white/80 hover:text-gold transition-colors border-b border-green-mid/30">Contato</a></li>
        <li><a href="https://mhnm.uem.mz/" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 py-3 text-sm font-semibold text-gold hover:text-white transition-colors"><i data-lucide="external-link" class="w-4 h-4"></i> Site do Museu</a></li>
      </ul>
    </div>
  </nav>

  <!-- Main Content -->
  <main id="main-content"></main>

  <!-- Footer -->
  <footer id="main-footer" class="bg-green-dark text-white">
    <div class="container mx-auto px-4 py-16">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
        <div>
          <div class="flex items-center gap-3 mb-4">
            <div class="logo-container">
              <img src="logo.png" alt="Logo" onerror="this.style.display='none'"/>
            </div>
            <div>
              <span class="font-display text-lg font-bold block">Biobanco</span>
              <span class="text-xs text-gold">Museu de História Natural — UEM</span>
            </div>
          </div>
          <p class="text-sm text-white/70 leading-relaxed">
            Preservando a biodiversidade moçambicana para as futuras gerações através da pesquisa científica e conservação.
          </p>
          <div class="flex items-center gap-3 mt-5">
            <a href="https://www.facebook.com/mhnm1913" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="w-9 h-9 rounded-full bg-white/10 hover:bg-gold hover:text-green-dark text-white flex items-center justify-center transition-colors">
              <svg viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4" aria-hidden="true"><path d="M24 12.07C24 5.41 18.63 0 12 0S0 5.41 0 12.07c0 6.02 4.39 11.01 10.13 11.93v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.69 4.53-4.69 1.31 0 2.68.24 2.68.24v2.97h-1.5c-1.49 0-1.96.93-1.96 1.89v2.25h3.32l-.53 3.49h-2.79V24C19.61 23.08 24 18.09 24 12.07z"/></svg>
            </a>
            <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="w-9 h-9 rounded-full bg-white/10 hover:bg-gold hover:text-green-dark text-white flex items-center justify-center transition-colors">
              <svg viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4" aria-hidden="true"><path d="M12 2.16c3.2 0 3.58.01 4.85.07 1.17.05 1.8.25 2.23.41.56.22.96.49 1.38.9.41.42.68.82.9 1.38.16.43.36 1.06.41 2.23.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.05 1.17-.25 1.8-.41 2.23-.22.56-.49.96-.9 1.38-.42.41-.82.68-1.38.9-.43.16-1.06.36-2.23.41-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-1.17-.05-1.8-.25-2.23-.41-.56-.22-.96-.49-1.38-.9-.41-.42-.68-.82-.9-1.38-.16-.43-.36-1.06-.41-2.23-.06-1.27-.07-1.65-.07-4.85s.01-3.58.07-4.85c.05-1.17.25-1.8.41-2.23.22-.56.49-.96.9-1.38.42-.41.82-.68 1.38-.9.43-.16 1.06-.36 2.23-.41 1.27-.06 1.65-.07 4.85-.07M12 0C8.74 0 8.33.01 7.05.07 5.78.13 4.9.33 4.14.63c-.79.3-1.46.72-2.13 1.38C1.35 2.68.93 3.35.63 4.14.33 4.9.13 5.78.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.06 1.27.26 2.15.56 2.91.3.79.72 1.46 1.38 2.13.67.66 1.34 1.08 2.13 1.38.76.3 1.64.5 2.91.56C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c1.27-.06 2.15-.26 2.91-.56.79-.3 1.46-.72 2.13-1.38.66-.67 1.08-1.34 1.38-2.13.3-.76.5-1.64.56-2.91.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.06-1.27-.26-2.15-.56-2.91-.3-.79-.72-1.46-1.38-2.13-.67-.66-1.34-1.08-2.13-1.38-.76-.3-1.64-.5-2.91-.56C15.67.01 15.26 0 12 0zm0 5.84A6.16 6.16 0 1 0 18.16 12 6.16 6.16 0 0 0 12 5.84zM12 16a4 4 0 1 1 4-4 4 4 0 0 1-4 4zm6.41-10.85a1.44 1.44 0 1 0 1.44 1.44 1.44 1.44 0 0 0-1.44-1.44z"/></svg>
            </a>
            <a href="http://www.youtube.com/@museudehistorianatural123" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="w-9 h-9 rounded-full bg-white/10 hover:bg-gold hover:text-green-dark text-white flex items-center justify-center transition-colors">
              <svg viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4" aria-hidden="true"><path d="M23.5 6.2a3.02 3.02 0 0 0-2.12-2.14C19.5 3.55 12 3.55 12 3.55s-7.5 0-9.38.51A3.02 3.02 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3.02 3.02 0 0 0 2.12 2.14c1.88.51 9.38.51 9.38.51s7.5 0 9.38-.51a3.02 3.02 0 0 0 2.12-2.14A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.55 15.57V8.43L15.82 12z"/></svg>
            </a>
            <a href="https://mhnm.uem.mz/" target="_blank" rel="noopener noreferrer" aria-label="Site do Museu" class="w-9 h-9 rounded-full bg-white/10 hover:bg-gold hover:text-green-dark text-white flex items-center justify-center transition-colors"><i data-lucide="external-link" class="w-4 h-4"></i></a>
          </div>
        </div>
        <div>
          <h4 class="font-display font-semibold mb-4 text-gold">Explorar</h4>
          <ul class="space-y-2 text-sm text-white/70">
            <li><a href="#" data-page="home"      class="hover:text-gold transition-colors">Início</a></li>
            <li><a href="#" data-page="sobre"     class="hover:text-gold transition-colors">Sobre Nós</a></li>
            <li><a href="#" data-page="servicos"  class="hover:text-gold transition-colors">Serviços</a></li>
            <li><a href="#" data-page="amostras"  class="hover:text-gold transition-colors">Amostras</a></li>
            <li><a href="#" data-page="galeria"   class="hover:text-gold transition-colors">Galeria</a></li>
            <li><a href="#" data-page="artigos"   class="hover:text-gold transition-colors">Artigos</a></li>
            <li><a href="#" data-page="noticias"  class="hover:text-gold transition-colors">Notícias</a></li>
            <li><a href="#" data-page="parceiros" class="hover:text-gold transition-colors">Parceiros</a></li>
          </ul>
        </div>
        <div>
          <h4 class="font-display font-semibold mb-4 text-gold">Contato</h4>
          <ul class="space-y-3 text-sm text-white/70">
            <li class="flex items-start gap-2">
              <i data-lucide="map-pin" class="h-4 w-4 mt-0.5 shrink-0 text-gold"></i>
              <span>Rua dos Lusíadas, Praça da Travessia do Zambeze nº 104, Maputo, Moçambique</span>
            </li>
            <li class="flex items-center gap-2">
              <i data-lucide="phone" class="h-4 w-4 shrink-0 text-gold"></i>
              <span>+258 85 143 2766</span>
            </li>
            <li class="flex items-center gap-2">
              <i data-lucide="mail" class="h-4 w-4 shrink-0 text-gold"></i>
              <span>mhn@uem.mz</span>
            </li>
            <li class="flex items-start gap-2">
              <i data-lucide="clock" class="h-4 w-4 mt-0.5 shrink-0 text-gold"></i>
              <span>Ter–Qui: 08:30–15:30 · Sex–Dom: 10:00–17:00</span>
            </li>
          </ul>
        </div>
        <div>
          <h4 class="font-display font-semibold mb-4 text-gold">Institucional</h4>
          <p class="text-sm text-white/70 leading-relaxed">
            O Museu de História Natural, da Universidade Eduardo Mondlane, é a instituição nacional dedicada ao estudo da
            taxonomia e sistemática da fauna de Moçambique, à educação ambiental e à divulgação do património faunístico.
          </p>
          <a href="https://mhnm.uem.mz/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-sm font-semibold text-gold hover:text-white transition-colors mt-4">
            Visitar o site oficial <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
          </a>
        </div>
      </div>
      <div class="border-t border-white/10 mt-12 pt-8 text-center text-sm text-white/50">
        <p id="copyright"></p>
      </div>
    </div>
  </footer>

  <script>
    // ============================================================
    // APP STATE
    // ============================================================
    let currentPage = '';
    let currentParams = {};

    const pageLoader  = document.getElementById('page-loader');
    const mainContent = document.getElementById('main-content');
    const navbar      = document.getElementById('navbar');
    const menuToggle  = document.getElementById('menu-toggle');
    const mobileMenu  = document.getElementById('mobile-menu');
    const menuIcon    = document.querySelector('.menu-icon');
    const closeIcon   = document.querySelector('.close-icon');
    const lightbox    = document.getElementById('lightbox');

    document.getElementById('copyright').textContent =
      `© ${new Date().getFullYear()} Biobanco — Museu Nacional de História Natural de Moçambique. Todos os direitos reservados.`;

    lucide.createIcons();
    // ============================================================
    // RE-EXECUTE SCRIPTS IN LOADED HTML
    // ============================================================
    function executeScripts(container) {
      container.querySelectorAll('script').forEach(oldScript => {
        const newScript = document.createElement('script');
        [...oldScript.attributes].forEach(attr => newScript.setAttribute(attr.name, attr.value));
        newScript.textContent = oldScript.textContent;
        oldScript.parentNode.replaceChild(newScript, oldScript);
      });
    }

    // ============================================================
    // PAGE LOADING VIA AJAX
    // ============================================================
    function loadPage(pageName, params = {}) {
      const sameParams = JSON.stringify(params) === JSON.stringify(currentParams);
      if (pageName === currentPage && sameParams) return;

      pageLoader.classList.add('active');
      mainContent.classList.add('loading');

      const pageFile = pageName === 'home' ? 'pages/home.php' : `pages/${pageName}.php`;
      const qs = Object.keys(params).length > 0 ? '?' + new URLSearchParams(params).toString() : '';

      fetch(pageFile + qs)
        .then(async response => {
          if (response.ok) return response.text();

          const contentType = response.headers.get('content-type') || '';
          let message = response.status === 404
            ? 'Página não encontrada'
            : 'Erro ao carregar a página';

          if (contentType.includes('application/json')) {
            const body = await response.json().catch(() => null);
            if (body?.error) {
              message = body.error;
            }
          }

          const error = new Error(message);
          error.status = response.status;
          throw error;
        })
        .then(html => {
          mainContent.innerHTML = html;
          currentPage   = pageName;
          currentParams = params;

          syncBrowserUrl(pageName, params);

          window.scrollTo({ top: 0, behavior: 'instant' });

          setTimeout(() => {
            pageLoader.classList.remove('active');
            mainContent.classList.remove('loading');
            lucide.createIcons();
            executeScripts(mainContent);
            initRevealObserver();
            initCounters();
            updateActiveNavLink(pageName);
            closeMobileMenu();
          }, 300);
        })
        .catch(error => {
          console.error('Error loading page:', error);
          const isNotFound = error?.status === 404;
          const title = isNotFound ? 'Página não encontrada' : 'Erro ao carregar a página';
          const description = isNotFound
            ? 'A página solicitada não pôde ser carregada.'
            : (error?.message || 'Ocorreu um problema ao carregar este conteúdo. Tente novamente.');

          mainContent.innerHTML = `
            <div class="min-h-screen flex items-center justify-center pt-20">
              <div class="text-center">
                <i data-lucide="alert-circle" class="w-16 h-16 text-gold mx-auto mb-4"></i>
                <h2 class="font-display text-2xl font-bold text-green-dark mb-2">${title}</h2>
                <p class="text-muted-foreground mb-6">${description}</p>
                <a href="#" data-page="home" class="inline-flex items-center gap-2 px-6 py-3 bg-green-dark text-white rounded-lg hover:bg-green-mid transition-colors">
                  <i data-lucide="home" class="w-5 h-5"></i>
                  Voltar ao Início
                </a>
              </div>
            </div>`;
          pageLoader.classList.remove('active');
          mainContent.classList.remove('loading');
          lucide.createIcons();
        });
    }

    // ============================================================
    // NAVIGATION
    // ============================================================
    function updateActiveNavLink(pageName) {
      document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
        if (link.dataset.page === pageName) link.classList.add('active');
      });
    }

    document.addEventListener('click', e => {
      const link = e.target.closest('[data-page]');
      if (link) {
        e.preventDefault();
        const page   = link.dataset.page;
        const params = {};
        if (link.dataset.id)     params.id     = link.dataset.id;
        if (link.dataset.offset) params.offset = link.dataset.offset;
        loadPage(page, params);
      }
    });

    function buildBrowserUrl(pageName, params = {}) {
      const url = new URL(window.location.href);
      url.search = '';

      if (pageName && pageName !== 'home') {
        url.searchParams.set('page', pageName);
      }

      Object.entries(params || {}).forEach(([key, value]) => {
        if (value !== undefined && value !== null && value !== '') {
          url.searchParams.set(key, String(value));
        }
      });

      return url;
    }

    function syncBrowserUrl(pageName, params = {}) {
      const target = buildBrowserUrl(pageName, params).toString();
      if (window.location.href !== target) {
        history.pushState({ page: pageName, params }, '', target);
      }
    }

    function getPageStateFromUrl() {
      const url = new URL(window.location.href);
      const page = url.searchParams.get('page') || 'home';
      const params = {};

      url.searchParams.forEach((value, key) => {
        if (key !== 'page') {
          params[key] = value;
        }
      });

      return { page, params };
    }

    window.addEventListener('popstate', () => {
      const state = getPageStateFromUrl();
      currentPage = '';
      currentParams = {};
      loadPage(state.page, state.params);
    });

    // ============================================================
    // MOBILE MENU
    // ============================================================
    menuToggle.addEventListener('click', () => {
      mobileMenu.classList.toggle('open');
      menuIcon.classList.toggle('hidden');
      closeIcon.classList.toggle('hidden');
    });

    function closeMobileMenu() {
      mobileMenu.classList.remove('open');
      menuIcon.classList.remove('hidden');
      closeIcon.classList.add('hidden');
    }

    // ============================================================
    // LIGHTBOX (global handler)
    // ============================================================
    document.addEventListener('click', e => {
      const item = e.target.closest('.gallery-item[data-src]');
      if (item) {
        document.getElementById('lightbox-img').src     = item.dataset.src;
        document.getElementById('lightbox-caption').textContent = item.dataset.title || '';
        lightbox.classList.add('active');
        return;
      }
      if (e.target === lightbox || e.target.id === 'lightbox-close') {
        lightbox.classList.remove('active');
        document.getElementById('lightbox-img').src = '';
      }
    });

    // ============================================================
    // SCROLL REVEAL
    // ============================================================
    function initRevealObserver() {
      const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
          if (entry.isIntersecting) entry.target.classList.add('visible');
        });
      }, { root: null, rootMargin: '-30px', threshold: 0.1 });

      document.querySelectorAll('.reveal, .reveal-left, .reveal-right').forEach(el => observer.observe(el));
    }

    // ============================================================
    // COUNTER ANIMATION
    // ============================================================
    function initCounters() {
      document.querySelectorAll('[data-count]').forEach(counter => {
        const target   = parseInt(counter.dataset.count);
        const duration = 2000;
        const start    = performance.now();
        function update(now) {
          const progress = Math.min((now - start) / duration, 1);
          const eased    = 1 - Math.pow(1 - progress, 4);
          counter.textContent = Math.floor(target * eased).toLocaleString() + '+';
          if (progress < 1) requestAnimationFrame(update);
        }
        requestAnimationFrame(update);
      });
    }

    // ============================================================
    // NAVBAR SCROLL
    // ============================================================
    let lastScroll = 0;
    window.addEventListener('scroll', () => {
      const cur = window.pageYOffset;
      if (cur <= 0) { navbar.style.transform = 'translateY(0)'; lastScroll = cur; return; }
      navbar.style.transform = (cur > lastScroll && cur > 100) ? 'translateY(-100%)' : 'translateY(0)';
      lastScroll = cur;
    });

    // ============================================================
    // LOAD INITIAL PAGE
    // ============================================================
    const initialState = getPageStateFromUrl();
    loadPage(initialState.page, initialState.params);
  </script>
</body>
</html>
