/**
 * sidebar.js — Sidebar Universal do Biobanco MHN (Versão SPA)
 * Arquitetura Single Page Application: Carrega conteúdo via AJAX sem recarregar a página.
 * © 2026 UEM - Museu de História Natural
 */

// ============================================================
// CONFIGURAÇÃO E CONSTANTES
// ============================================================

const CONFIG = {
    storageKeys: {
        user: 'biobank_user',
        theme: 'biobank_theme',
        sidebarCollapsed: 'biobank_sidebar_collapsed'
    },
    selectors: {
        contentContainer: '#app-content', // Onde o HTML será injetado
        sidebarContainer: '#sidebar-container',
        pageLoader: '#page-loader-overlay'
    },
    animation: {
        duration: 280,
        stagger: 35,
        easing: 'cubic-bezier(0.4, 0, 0.2, 1)'
    }
};

// Cache do utilizador
let _userCache = null;
let _permissionsCache = null;

// ============================================================
// UTILITÁRIO DE PERMISSÕES
// ============================================================

function _getCachedUser() {
    if (_userCache) return _userCache;
    try {
        _userCache = JSON.parse(localStorage.getItem(CONFIG.storageKeys.user) || 'null');
        return _userCache;
    } catch {
        return null;
    }
}

function invalidateUserCache() {
    _userCache = null;
    _permissionsCache = null;
}

function getPermissions() {
    if (_permissionsCache) return _permissionsCache;
    const user = _getCachedUser();
    _permissionsCache = Array.isArray(user?.permissions) ? user.permissions : [];
    return _permissionsCache;
}

function isAdminProfile(profile) {
    return ['admin', 'administrador'].includes(String(profile || '').toLowerCase());
}

function hasPermission(permission) {
    const user = _getCachedUser();
    if (isAdminProfile(user?.profile)) return true;
    return getPermissions().includes(permission);
}

function hasAllPermissions(...permissions) {
    return permissions.every(p => hasPermission(p));
}

function hasAnyPermission(...permissions) {
    return permissions.some(p => hasPermission(p));
}

// ============================================================
// DEFINIÇÃO DOS ITENS DE NAVEGAÇÃO
// ============================================================

const NAV_ITEMS = [
    { type: 'section', label: 'Principal' },
    { type: 'link', href: 'dashboard.html', label: 'Dashboard', icon: 'layout-dashboard', permission: 'dashboard.view' },

    { type: 'section', label: 'Laboratório' },
    { type: 'link', href: 'amostras.html', label: 'Amostras', icon: 'test-tube-2', permission: 'samples.view' },
    { type: 'link', href: 'geleiras.html', label: 'Geleiras', icon: 'snowflake', permission: 'freezers.view' },
    { type: 'link', href: 'processamento.html', label: 'Processamento', icon: 'dna', permission: 'processing.view' },
    { type: 'link', href: 'equipamentos.html', label: 'Equipamentos', icon: 'microscope', permission: 'equipment.view' },
    { type: 'link', href: 'problemas.html', label: 'Problemas', icon: 'siren', permission: 'problems.view' },

    { type: 'section', label: 'Administração' },
    { type: 'link', href: 'relatorios.html', label: 'Relatórios', icon: 'file-bar-chart', permission: 'reports.view' },
    { type: 'link', href: 'contratos.html', label: 'Contratos', icon: 'file-stack', permission: 'contracts.view' },
    { type: 'link', href: 'utilizadores.html', label: 'Utilizadores', icon: 'users', permission: 'users.manage' },
    { type: 'link', href: 'configuracoes.html', label: 'Configurações', icon: 'settings', permission: 'settings.view' },

    { type: 'section', label: 'Externo' },
    // Para links externos, usamos 'external: true'. O SPA não carregará via AJAX, mas navegará na mesma aba.
    { type: 'link', href: 'website.html', label: 'Website MHN', icon: 'globe', permission: 'website.view', external: true }
];

const PAGE_THEME_MAP = {
    'index.html': 'auth',
    'dashboard.html': 'dashboard',
    'amostras.html': 'samples',
    'geleiras.html': 'freezers',
    'equipamentos.html': 'equipment',
    'processamento.html': 'processing',
    'relatorios.html': 'reports',
    'problemas.html': 'problems',
    'contratos.html': 'contracts',
    'utilizadores.html': 'users',
    'configuracoes.html': 'settings',
    'website.html': 'website'
};

// ============================================================
// MOTOR SPA (AJAX NAVIGATION)
// ============================================================

/**
 * Inicializa o sistema de navegação SPA.
 */
function _initSpaNavigation() {
    // Intercepta cliques no container da sidebar
    document.querySelector(CONFIG.selectors.sidebarContainer)?.addEventListener('click', (e) => {
        const link = e.target.closest('a[data-spa-link]');
        if (link) {
            e.preventDefault();
            const url = link.getAttribute('href');
            navigateTo(url);
        }
    });

    // Lida com botões Voltar/Avançar do navegador
    window.addEventListener('popstate', (event) => {
        if (event.state && event.state.url) {
            _loadPageContent(event.state.url, false);
        } else {
            // Fallback para o primeiro carregamento
            _loadPageContent(window.location.href, false);
        }
    });
}

/**
 * Navega para uma URL específica via AJAX.
 * @param {string} url
 */
function navigateTo(url) {
    // Se for URL externa, navega normalmente na mesma aba
    if (url.startsWith('http') && !url.includes(window.location.host)) {
        window.location.href = url;
        return;
    }

    // Atualiza a URL no navegador
    history.pushState({ url }, '', url);
    
    // Carrega o conteúdo
    _loadPageContent(url, true);
}

function _resolvePageTheme(urlOrPath) {
    const source = urlOrPath || window.location.pathname || 'dashboard.html';
    const clean = source.split('?')[0].split('#')[0];
    const currentPage = clean.split('/').pop() || 'dashboard.html';
    return PAGE_THEME_MAP[currentPage] || 'dashboard';
}

function _ensureBodyPageTheme(urlOrPath) {
    if (!document.body) return;
    document.body.dataset.page = _resolvePageTheme(urlOrPath);
    document.body.classList.add('bg-grid');
}

/**
 * Carrega o conteúdo HTML de uma página via fetch e injeta no container.
 * @param {string} url
 * @param {boolean} animate - Se deve animar a transição
 */
async function _loadPageContent(url, animate = true) {
    const container = document.querySelector(CONFIG.selectors.contentContainer);
    const loader = document.querySelector(CONFIG.selectors.pageLoader);

    if (!container) {
        console.warn(`Container de conteúdo "${CONFIG.selectors.contentContainer}" não encontrado. Recarregando página.`);
        window.location.href = url;
        return;
    }

    try {
        // 1. Mostrar Loader / Iniciar Transição
        if (animate) {
            container.style.opacity = '0';
            container.style.transform = 'translateY(8px)';
            container.style.transition = `opacity 150ms ease, transform 150ms ease`;
        }
        loader?.classList.remove('hidden');

        // 2. Fetch da página
        const response = await fetch(url);
        if (!response.ok) throw new Error(`Erro ${response.status}: ${response.statusText}`);

        const htmlText = await response.text();

        // 3. Parsear o HTML recebido
        const parser = new DOMParser();
        const doc = parser.parseFromString(htmlText, 'text/html');

        // 4. Extrair o conteúdo principal da nova página
        const newContent = doc.querySelector(CONFIG.selectors.contentContainer);
        const newTitle = doc.querySelector('title')?.innerText || 'Biobanco MHN';

        // 5. Atualizar o DOM
        if (newContent) {
            // Pequeno delay para a transição de saída
            await new Promise(r => setTimeout(r, animate ? 150 : 0));

            container.innerHTML = newContent.innerHTML;
            document.title = newTitle;

            // Re-executar scripts dentro do novo HTML (se houver scripts inline)
            _executeScripts(container);

            // Resetar estado visual
            if (animate) {
                container.style.opacity = '1';
                container.style.transform = 'translateY(0)';
            }

            // Scroll para o topo
            window.scrollTo(0, 0);

            // Re-inicializar ícones Lucide
            if (typeof lucide !== 'undefined') lucide.createIcons();

            _ensureBodyPageTheme(url);

            // Disparar evento customizado para notificar que a página mudou
            window.dispatchEvent(new CustomEvent('pageLoaded', { detail: { url } }));
        } else {
            console.error('O conteúdo recebido não possui o container esperado. Recarregando...');
            window.location.href = url;
        }

    } catch (error) {
        console.error('Falha ao carregar página via AJAX:', error);
        // Fallback: recarrega a página normalmente
        window.location.href = url;
    } finally {
        loader?.classList.add('hidden');
        // Marcar link ativo na sidebar
        _updateActiveNavItem();
    }
}

/**
 * Executa scripts <script> encontrados dentro do conteúdo carregado.
 * Necessário pois innerHTML não executa scripts.
 */
function _executeScripts(container) {
    container.querySelectorAll('script').forEach(oldScript => {
        const newScript = document.createElement('script');
        if (oldScript.src) {
            newScript.src = oldScript.src;
        } else {
            newScript.textContent = oldScript.textContent;
        }
        document.body.appendChild(newScript);
        oldScript.remove(); // Limpeza
    });
}

/**
 * Atualiza a classe 'active' na sidebar baseada na URL atual.
 */
function _updateActiveNavItem() {
    const currentPath = window.location.pathname.split('/').pop() || 'dashboard.html';
    
    document.querySelectorAll('#sidebar .nav-item').forEach(item => {
        const href = item.getAttribute('href');
        const isActive = href === currentPath;

        item.classList.toggle('active', isActive);
        item.classList.toggle('bg-uem-green/10', isActive);
        item.classList.toggle('text-uem-green', isActive);
        item.classList.toggle('border-uem-green/20', isActive);
        item.classList.toggle('font-semibold', isActive);
    });
}

// ============================================================
// GERAÇÃO DO HTML DA SIDEBAR
// ============================================================

function _buildNavHTML() {
    // No modo SPA, usamos data-spa-link para identificar links internos
    // mantemos href para acessibilidade e SEO progressivo
    
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';
    let html = '';
    let pendingSection = '';

    NAV_ITEMS.forEach(item => {
        if (item.type === 'section') {
            pendingSection = `
                <p class="px-3 py-2 mt-4 text-[10px] font-bold uppercase tracking-widest text-slate-500 dark:text-gray-600 sidebar-text first:mt-0 nav-section">
                    ${item.label}
                </p>`;
            return;
        }

        if (item.type === 'link') {
            if (item.permission && !hasPermission(item.permission)) return;

            if (pendingSection) {
                html += pendingSection;
                pendingSection = '';
            }

            const isActive = currentPage === item.href;
            const activeClass = isActive
                ? 'bg-uem-green/10 text-uem-green border border-uem-green/20 font-semibold active'
                : 'text-slate-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-gray-200';
            
            // Links externos não têm data-spa-link e não são interceptados pelo router
            const spaAttr = !item.external ? 'data-spa-link' : '';
            
            html += `
                <a href="${item.href}" 
                   ${spaAttr}
                   class="nav-item flex items-center gap-3 px-3 py-3 rounded-xl text-sm transition-all duration-200 nav-link ${activeClass}"
                   id="nav-${item.href.replace('.html', '')}">
                    <i data-lucide="${item.icon}" class="w-5 h-5 shrink-0 transition-transform duration-200"></i>
                    <span class="sidebar-text">${item.label}</span>
                </a>`;
        }
    });

    return html;
}

function _buildSidebarHTML() {
    const navHTML = _buildNavHTML();
    const user = _getCachedUser();
    const name = user?.name || user?.username || 'Utilizador';
    const profile = user?.profile || '—';
    const initials = name.split(' ').filter(Boolean).slice(0, 2).map(w => w[0].toUpperCase()).join('') || '?';

    return `
<aside id="sidebar"
       class="w-64 bg-white dark:bg-dark-card border-r border-gray-200 dark:border-gray-700/50
              flex flex-col shrink-0 h-screen sticky top-0 transition-all duration-300 ease-out"
       role="navigation">

    <!-- Stripe -->
    <div class="h-1 bg-gradient-to-r from-uem-green via-uem-yellow to-uem-red shrink-0"></div>

    <!-- Logo -->
    <div class="p-5 flex items-center gap-3 sidebar-logo">
        <img src="assets/WhatsApp Image 2026-06-16 at 8.41.51 AM.png"
             alt="Biobanco de Biodiversidade Animal"
             class="h-10 w-auto shrink-0 object-contain transition-transform duration-200 hover:scale-105">
        <div class="sidebar-text overflow-hidden">
            <h1 class="font-bold text-base leading-tight text-gray-900 dark:text-white tracking-tight">MHN Biobank</h1>
            <p class="text-xs text-gray-500 dark:text-dark-muted font-mono">v2.3 MPA</p>
        </div>
    </div>

    <!-- Navegação -->
    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1" id="sidebar-nav">
        ${navHTML}
    </nav>

    <!-- Footer -->
    <div class="p-3 border-t border-gray-200 dark:border-gray-700/50 space-y-2 sidebar-footer">
        <!-- User Info -->
        <div class="sidebar-text flex items-center gap-3 px-3 py-2.5 rounded-xl bg-gray-100 dark:bg-white/5">
            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-uem-green to-emerald-600 flex items-center justify-center text-white text-xs font-bold shrink-0 shadow-sm">
                ${initials}
            </div>
            <div class="overflow-hidden">
                <p id="sidebarUserName" class="text-sm font-semibold text-gray-900 dark:text-white truncate">${name}</p>
                <p id="sidebarUserProfile" class="text-xs text-gray-500 dark:text-dark-muted truncate">${profile}</p>
            </div>
        </div>

        <!-- Actions -->
        <div class="space-y-1">
            <button onclick="toggleSidebar()"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-600 dark:text-gray-500 hover:text-slate-900 dark:hover:text-gray-200 hover:bg-slate-100 dark:hover:bg-white/5 active:scale-[0.98] transition-all duration-150 text-sm group">
                <i data-lucide="panel-left-close" class="w-5 h-5 shrink-0 transition-transform duration-200 group-hover:scale-110" id="collapseIcon"></i>
                <span class="sidebar-text">Recolher</span>
            </button>

            <button onclick="toggleTheme()"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-600 dark:text-gray-500 hover:text-slate-900 dark:hover:text-gray-200 hover:bg-slate-100 dark:hover:bg-white/5 active:scale-[0.98] transition-all duration-150 text-sm group">
                <i data-lucide="sun" class="w-5 h-5 shrink-0 hidden dark:block transition-transform duration-200 group-hover:rotate-12"></i>
                <i data-lucide="moon" class="w-5 h-5 shrink-0 block dark:hidden transition-transform duration-200 group-hover:-rotate-12"></i>
                <span class="sidebar-text">Alternar Tema</span>
            </button>

            <button type="button" onclick="handleSidebarLogout()"
                    class="w-full flex items-center justify-center gap-2 bg-red-50 dark:bg-red-950/40 border border-red-200 dark:border-red-900/30 text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/30 active:scale-[0.98] px-3 py-2.5 rounded-xl text-sm font-semibold transition-all duration-150 group">
                <i data-lucide="log-out" class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover:-translate-x-0.5"></i>
                <span class="sidebar-text">Sair</span>
            </button>
        </div>
    </div>
</aside>`;
}

// ============================================================
// INJEÇÃO E CICLO DE VIDA
// ============================================================

function _injectSidebar() {
    const container = document.querySelector(CONFIG.selectors.sidebarContainer);
    if (!container) return;

    container.innerHTML = _buildSidebarHTML();
    
    if (typeof lucide !== 'undefined') lucide.createIcons();
    
    // Inicializa navegação SPA após injeção
    _initSpaNavigation();
    
    // Animações
    requestAnimationFrame(() => {
        const logo = document.querySelector('.sidebar-logo');
        if (logo) logo.style.animation = `fadeIn ${CONFIG.animation.duration}ms ${CONFIG.animation.easing} forwards`;
        
        const items = document.querySelectorAll('#sidebar-nav .nav-link, #sidebar-nav .nav-section');
        items.forEach((item, i) => {
            item.style.opacity = '0';
            setTimeout(() => {
                item.style.transition = `opacity ${CONFIG.animation.duration}ms ${CONFIG.animation.easing}`;
                item.style.opacity = '1';
            }, i * CONFIG.animation.stagger + 50);
        });
    });
}

// ============================================================
// TEMA E UI HELPERS
// ============================================================

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const icon = document.getElementById('collapseIcon');
    if (!sidebar) return;

    const isCollapsed = sidebar.classList.toggle('w-16');
    sidebar.classList.toggle('w-64', !isCollapsed);

    sidebar.querySelectorAll('.sidebar-text').forEach(el => {
        el.classList.toggle('hidden', isCollapsed);
        el.style.opacity = isCollapsed ? '0' : '1';
    });

    if (icon) {
        icon.setAttribute('data-lucide', isCollapsed ? 'panel-left-open' : 'panel-left-close');
        if (typeof lucide !== 'undefined') lucide.createIcons();
    }

    localStorage.setItem(CONFIG.storageKeys.sidebarCollapsed, isCollapsed ? '1' : '0');
    window.dispatchEvent(new CustomEvent('sidebarToggle', { detail: { collapsed: isCollapsed } }));
}

function _restoreSidebarState() {
    if (localStorage.getItem(CONFIG.storageKeys.sidebarCollapsed) !== '1') return;
    const sidebar = document.getElementById('sidebar');
    if (!sidebar) return;

    sidebar.classList.remove('w-64');
    sidebar.classList.add('w-16');
    sidebar.querySelectorAll('.sidebar-text').forEach(el => el.classList.add('hidden'));
    
    const icon = document.getElementById('collapseIcon');
    if (icon) icon.setAttribute('data-lucide', 'panel-left-open');
    if (typeof lucide !== 'undefined') lucide.createIcons();
}

function toggleTheme() {
    const html = document.documentElement;
    const isDark = html.classList.toggle('dark');
    localStorage.setItem(CONFIG.storageKeys.theme, isDark ? 'dark' : 'light');
    if (typeof lucide !== 'undefined') lucide.createIcons();
    window.dispatchEvent(new CustomEvent('themeChange', { detail: { isDark } }));
}

function handleSidebarLogout() {
    const modal = document.getElementById('modalLogout');

    // Se a página tiver modal de confirmação, mantém a UX actual.
    if (modal) {
        if (typeof openModal === 'function') {
            openModal('modalLogout');
            return;
        }

        modal.classList.remove('hidden');
        modal.classList.add('modal-open');
        if (typeof lucide !== 'undefined') lucide.createIcons();
        return;
    }

    // Fallback universal: termina a sessão imediatamente.
    if (typeof auth !== 'undefined' && typeof auth.logout === 'function') {
        auth.logout();
        return;
    }

    localStorage.removeItem('biobank_token');
    localStorage.removeItem('biobank_user');
    window.location.href = 'index.html';
}

function _applyStoredTheme() {
    const stored = localStorage.getItem(CONFIG.storageKeys.theme);
    // Por omissão: tema claro institucional. Escuro apenas se o utilizador o escolher.
    if (stored === 'dark') {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
}

_applyStoredTheme();

// ============================================================
// ESTILOS SPA E TEMA
// ============================================================

(function _injectStyles() {
    if (!document.getElementById('biobank-theme-styles') && !document.querySelector('link[href="theme.css"], link[href$="/theme.css"]')) {
        const link = document.createElement('link');
        link.id = 'biobank-theme-styles';
        link.rel = 'stylesheet';
        link.href = 'theme.css';
        document.head.appendChild(link);
    }

    const style = document.createElement('style');
    style.textContent = `
        /* Variáveis e Correções de Tema (resumido para brevidade, manter o original) */
        :root { --bg-page: #f1f5f9; --bg-card: #ffffff; --text-main: #0f172a; --border: #e2e8f0; --transition-spa: 150ms; }
        .dark { --bg-page: #0f172a; --bg-card: #1e293b; --text-main: #f1f5f9; --border: rgba(255,255,255,0.07); }
        body { background-color: var(--bg-page); color: var(--text-main); font-family: 'Inter', sans-serif; }
        
        /* Transição SPA do container de conteúdo */
        ${CONFIG.selectors.contentContainer} {
            transition: opacity var(--transition-spa) ease, transform var(--transition-spa) ease;
        }

        /* Correções Modo Claro (Resumo) */
        html:not(.dark) .bg-dark-card, html:not(.dark) .bg-gray-800 { background-color: #fff !important; border: 1px solid var(--border) !important; }
        html:not(.dark) #sidebar { background-color: #fff !important; border-right-color: var(--border) !important; }
        html:not(.dark) .text-gray-400, html:not(.dark) .text-dark-muted { color: #334155 !important; }
        
        /* Nav Item Ativo */
        .nav-item.active, .nav-item[class*="bg-uem-green"] { background-color: rgba(0,151,57,0.10) !important; color: #009739 !important; font-weight: 600; }

        /* Sidebar recolhida */
        #sidebar.w-16 .sidebar-logo,
        #sidebar.w-16 .nav-link,
        #sidebar.w-16 .sidebar-footer button {
            justify-content: center !important;
            gap: 0 !important;
        }
        #sidebar.w-16 .sidebar-logo { padding-inline: 0.75rem !important; }
        #sidebar.w-16 #sidebar-nav,
        #sidebar.w-16 .sidebar-footer { padding-inline: 0.5rem !important; }
        #sidebar.w-16 .nav-section { display: none !important; }
        #sidebar.w-16 .nav-link { padding-inline: 0.75rem !important; }
        #sidebar.w-16 .sidebar-logo > div:first-child,
        #sidebar.w-16 .nav-link i { margin-inline: auto !important; }
        
        /* Loader Overlay */
        #page-loader-overlay {
            position: fixed; inset: 0; z-index: 9999; pointer-events: none; display: flex; align-items: center; justify-content: center;
            background: rgba(255,255,255,0.7); transition: opacity 200ms;
        }
        .dark #page-loader-overlay { background: rgba(15,23,42,0.7); }
        #page-loader-overlay.hidden { opacity: 0; }
        #page-loader-overlay .spinner { width: 40px; height: 40px; border: 3px solid var(--border); border-top-color: #009739; border-radius: 50%; animation: spin 0.8s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    `;
    document.head.appendChild(style);

    // Injeta Loader no body se não existir
    if (!document.getElementById('page-loader-overlay')) {
        const loader = document.createElement('div');
        loader.id = 'page-loader-overlay';
        loader.className = 'hidden';
        loader.innerHTML = '<div class="spinner"></div>';
        document.body.appendChild(loader);
    }
})();

// ============================================================
// INICIALIZAÇÃO
// ============================================================

document.addEventListener('DOMContentLoaded', () => {
    _ensureBodyPageTheme();
    _injectSidebar();
    _restoreSidebarState();
    _applyPermissionGuards();
});

function _applyPermissionGuards() {
    document.querySelectorAll('[data-permission]').forEach(el => {
        if (!hasPermission(el.getAttribute('data-permission'))) {
            el.style.display = 'none';
        }
    });
}

// Exportar globalmente
window.hasPermission = hasPermission;
window.toggleSidebar = toggleSidebar;
window.toggleTheme = toggleTheme;
window.handleSidebarLogout = handleSidebarLogout;
window.navigateTo = navigateTo; // Expõe função para uso manual se necessário
window.invalidateUserCache = invalidateUserCache;
window.isAdminProfile = isAdminProfile;