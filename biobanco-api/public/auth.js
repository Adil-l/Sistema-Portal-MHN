/**
 * auth.js — Núcleo de Comunicação do Biobanco MHN
 * Importar em TODAS as páginas protegidas (ANTES de sidebar.js).
 * Versão MPA | © 2026 UEM - Museu de História Natural
 *
 * Dependências: nenhuma (vanilla JS puro)
 * Expõe globalmente: api, auth
 */

// ============================================================
// CONFIGURAÇÃO BASE DA API
// ============================================================
function resolveApiBase() {
    const metaBase = document.querySelector('meta[name="biobank-api-base"]')?.content?.trim();
    const isFile = window.location.protocol === 'file:';

    if (!isFile && window.location.origin) {
        return `${window.location.origin}/api`;
    }

    return metaBase || 'http://127.0.0.1:8000/api';
}

const API_BASE = resolveApiBase();
const APP_BASE = API_BASE.replace(/\/api\/?$/, '');
const STORAGE_BASE = `${APP_BASE}/storage`;

const api = {
    /**
     * Wrapper de fetch com Authorization automático.
     * @param {string} endpoint  — ex: '/samples', '/samples/1'
     * @param {object} options   — mesmas opções do fetch nativo
     * @returns {Promise<Response>}
     */
    async request(endpoint, options = {}) {
        const token = localStorage.getItem('biobank_token');
        const isFormData = options.body instanceof FormData;

        const defaultHeaders = {
            'Accept':        'application/json',
        };

        if (!isFormData) {
            defaultHeaders['Content-Type'] = 'application/json';
        }

        if (token) {
            defaultHeaders['Authorization'] = `Bearer ${token}`;
        }

        const config = {
            ...options,
            headers: {
                ...defaultHeaders,
                ...(options.headers || {}),
            },
        };

        const response = await fetch(`${API_BASE}${endpoint}`, config);

        // Token expirado / inválido → forçar logout
        if (response.status === 401) {
            auth.logout();
            return; // interrompe o fluxo
        }

        return response;
    },

    // Atalhos convenientes
    get(endpoint)              { return this.request(endpoint, { method: 'GET' }); },
    post(endpoint, data)       { return this.request(endpoint, { method: 'POST',   body: JSON.stringify(data) }); },
    put(endpoint, data)        { return this.request(endpoint, { method: 'PUT',    body: JSON.stringify(data) }); },
    patch(endpoint, data)      { return this.request(endpoint, { method: 'PATCH',  body: JSON.stringify(data) }); },
    delete(endpoint)           { return this.request(endpoint, { method: 'DELETE' }); },
};

// ============================================================
// MÓDULO DE AUTENTICAÇÃO
// ============================================================
const auth = {
    /**
     * Faz login, guarda token e utilizador no localStorage,
     * redireciona para dashboard.html
     *
     * @param {string} login    — campo 'login' da tabela users
     * @param {string} password
     * @returns {Promise<{ok: boolean, message?: string}>}
     */
    async login(login, password) {
        try {
            const response = await fetch(`${API_BASE}/login`, {
                method:  'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body:    JSON.stringify({ login, password }),
            });

            const data = await response.json();

            if (!response.ok) {
                return { ok: false, message: data.message || 'Credenciais inválidas.' };
            }

            // Espera payload: { access_token, user: { id, name, login, profile, permissions: [...], expires_at, is_active } }
            // Normalizar permissions: Laravel envia uma Collection que o JSON serializa como array,
            // mas garantimos Array.from() para compatibilidade total com sidebar.js
            const user = {
                ...data.user,
                permissions: Array.from(data.user.permissions || []),
            };

            localStorage.setItem('biobank_token', data.access_token);
            localStorage.setItem('biobank_user',  JSON.stringify(user));

            window.location.href = 'dashboard.html';
            return { ok: true };

        } catch (err) {
            console.error('[auth.login]', err);
            return { ok: false, message: 'Erro de ligação ao servidor. Verifique a API.' };
        }
    },

    /**
     * Termina sessão: limpa localStorage e redireciona para login.
     */
    logout() {
        // Notificar o backend (best-effort, não bloqueia)
        const token = localStorage.getItem('biobank_token');
        if (token) {
            fetch(`${API_BASE}/logout`, {
                method:  'POST',
                headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' },
            }).catch(() => {});
        }

        localStorage.removeItem('biobank_token');
        localStorage.removeItem('biobank_user');
        window.location.href = 'index.html';
    },

    /**
     * Retorna o objecto do utilizador autenticado (do localStorage).
     * @returns {object|null}
     */
    getUser() {
        try {
            return JSON.parse(localStorage.getItem('biobank_user'));
        } catch {
            return null;
        }
    },

    /**
     * Retorna true se o utilizador tem perfil de Administrador.
     * @returns {boolean}
     */
    isAdmin() {
        const user = this.getUser();
        if (!user) return false;
        const p = String(user.profile || '').toLowerCase();
        return p === 'administrador' || p === 'admin';
    },

    /**
     * Retorna true se existe um token válido no localStorage.
     * (Validação real de expiração é feita pelo backend a cada request.)
     * @returns {boolean}
     */
    isLoggedIn() {
        return !!localStorage.getItem('biobank_token');
    },

    /**
     * Verifica se o utilizador tem uma permissão específica.
     * Equivalente à função global hasPermission() de sidebar.js —
     * pode ser usado antes de sidebar.js carregar (ex: em scripts inline).
     * Administradores têm sempre acesso total.
     *
     * @param {string} permission  — ex: 'samples.create'
     * @returns {boolean}
     *
     * @example
     * if (auth.hasPermission('reports.view')) { ... }
     */
    hasPermission(permission) {
        const user = this.getUser();
        if (!user) return false;
        if (this.isAdmin()) return true;
        return Array.isArray(user.permissions) && user.permissions.includes(permission);
    },
};

// ============================================================
// PROTEÇÃO DE ROTA
// Executado automaticamente ao carregar qualquer página protegida.
// Em index.html NÃO incluir este ficheiro (ou usar o flag abaixo).
// ============================================================
(function routeGuard() {
    // Páginas que NÃO precisam de autenticação
    const PUBLIC_PAGES = ['index.html', '/'];

    const currentPage = window.location.pathname.split('/').pop() || 'index.html';

    if (PUBLIC_PAGES.includes(currentPage)) return; // é página pública, não verificar

    if (!auth.isLoggedIn()) {
        window.location.href = 'index.html';
        return;
    }

    // Conta expirada?
    const user = auth.getUser();
    if (user?.expires_at) {
        const expiry = new Date(user.expires_at);
        if (expiry < new Date()) {
            auth.logout();
            return;
        }
    }

    // Preencher elementos de UI comuns a todas as páginas, se existirem.
    // Nota: _setActiveNav já não é necessário aqui — sidebar.js deteta a página activa automaticamente.
    document.addEventListener('DOMContentLoaded', () => {
        _populateUserUI(user);
        _applyAdminVisibility(user);
    });
})();

// ============================================================
// HELPERS INTERNOS
// ============================================================

/**
 * Preenche nome, perfil e iniciais no header.
 */
function _populateUserUI(user) {
    if (!user) return;

    const initials = user.name
        .split(' ')
        .slice(0, 2)
        .map(w => w[0])
        .join('')
        .toUpperCase();

    document.querySelectorAll('[id="headerUserName"]').forEach(el => {
        el.textContent = user.name;
    });

    document.querySelectorAll('[id="headerUserProfile"]').forEach(el => {
        el.textContent = user.profile;
    });

    document.querySelectorAll('[id="headerUserInitials"]').forEach(el => {
        el.textContent = initials;
    });
}

/**
 * Esconde elementos marcados com .admin-only se não for admin.
 */
function _applyAdminVisibility(user) {
    if (!user) return;
    const profile = String(user.profile || '').toLowerCase();
    if (!['admin', 'administrador'].includes(profile)) {
        document.querySelectorAll('.admin-only').forEach(el => {
            el.style.display = 'none';
        });
    }
}

/**
 * Marca o item da sidebar correspondente à página actual como activo.
 * Convencão: cada <a> ou <button> de nav tem id="nav-{pageName}" e href="{pageName}.html"
 */
function _setActiveNav(currentPage) {
    const pageName = currentPage.replace('.html', '');
    const navItem  = document.getElementById(`nav-${pageName}`);
    if (navItem) navItem.classList.add('active');
}

// ============================================================
// TOAST GLOBAL
// ============================================================

function _ensureToastHost() {
    if (document.getElementById('app-toast-host')) {
        return document.getElementById('app-toast-host');
    }

    const host = document.createElement('div');
    host.id = 'app-toast-host';
    host.style.position = 'fixed';
    host.style.top = '1.25rem';
    host.style.right = '1.25rem';
    host.style.zIndex = '99999';
    host.style.display = 'flex';
    host.style.flexDirection = 'column';
    host.style.gap = '0.75rem';
    host.style.width = 'min(24rem, calc(100vw - 2rem))';
    host.style.pointerEvents = 'none';
    document.body.appendChild(host);
    return host;
}

function showAppToast(type = 'info', message = '') {
    if (!message) return;

    const host = _ensureToastHost();
    const isDark = document.documentElement.classList.contains('dark');
    const palette = {
        success: {
            bg: isDark ? 'rgba(5,46,22,0.92)' : 'rgba(240,253,244,0.96)',
            border: isDark ? '1px solid rgba(34,197,94,0.32)' : '1px solid rgba(34,197,94,0.18)',
            color: isDark ? '#bbf7d0' : '#166534',
            accent: 'Sucesso'
        },
        error: {
            bg: isDark ? 'rgba(69,10,10,0.94)' : 'rgba(254,242,242,0.97)',
            border: isDark ? '1px solid rgba(248,113,113,0.34)' : '1px solid rgba(248,113,113,0.18)',
            color: isDark ? '#fecaca' : '#b91c1c',
            accent: 'Erro'
        },
        info: {
            bg: isDark ? 'rgba(23,37,84,0.92)' : 'rgba(239,246,255,0.97)',
            border: isDark ? '1px solid rgba(96,165,250,0.32)' : '1px solid rgba(96,165,250,0.18)',
            color: isDark ? '#dbeafe' : '#1d4ed8',
            accent: 'Informação'
        }
    };

    const cfg = palette[type] || palette.info;
    const toast = document.createElement('div');
    toast.setAttribute('role', 'status');
    toast.style.pointerEvents = 'auto';
    toast.style.background = cfg.bg;
    toast.style.border = cfg.border;
    toast.style.color = cfg.color;
    toast.style.borderRadius = '1rem';
    toast.style.padding = '0.9rem 1rem';
    toast.style.boxShadow = isDark
        ? '0 20px 40px rgba(15,23,42,0.32)'
        : '0 20px 40px rgba(15,23,42,0.12)';
    toast.style.backdropFilter = 'blur(12px)';
    toast.style.transform = 'translateY(-10px)';
    toast.style.opacity = '0';
    toast.style.transition = 'opacity 180ms ease, transform 180ms ease';
    toast.innerHTML = `
        <div style="display:flex; gap:.75rem; align-items:flex-start;">
            <div style="width:.7rem; height:.7rem; margin-top:.35rem; border-radius:999px; background:currentColor; opacity:.9; flex-shrink:0;"></div>
            <div style="min-width:0;">
                <div style="font-size:.78rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; opacity:.82;">${cfg.accent}</div>
                <div style="font-size:.92rem; line-height:1.4; margin-top:.2rem;">${String(message)}</div>
            </div>
        </div>
    `;

    host.appendChild(toast);
    requestAnimationFrame(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
    });

    const close = () => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-8px)';
        setTimeout(() => toast.remove(), 180);
    };

    toast._timeout = setTimeout(close, type === 'error' ? 6000 : 4200);
    toast.addEventListener('click', close);
}

window.showAppToast = showAppToast;
