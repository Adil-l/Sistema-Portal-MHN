# Guia de Integração — sidebar.js
## Biobanco MHN · v2.0 MPA

---

## 1. Estrutura de Ficheiros

```
/
├── index.html           ← Login (NÃO incluir sidebar.js aqui)
├── dashboard.html
├── amostras.html
├── geleiras.html
├── processamento.html
├── equipamentos.html
├── relatorios.html
├── utilizadores.html
├── configuracoes.html
│
├── auth.js              ← Autenticação (carregado ANTES de sidebar.js)
└── sidebar.js           ← Sidebar universal (este ficheiro)
```

---

## 2. O que o Backend precisa de enviar no Login

O payload do endpoint `POST /api/login` deve incluir o array `permissions`:

```json
{
    "access_token": "...",
    "user": {
        "id": 1,
        "name": "Maria Silva",
        "login": "maria.silva",
        "email": "maria@mhn.uem.mz",
        "profile": "Técnico",
        "expires_at": "2027-01-01",
        "is_active": true,
        "permissions": ["dashboard.view", "samples.view", "samples.create", "processing.view"]
    }
}
```

No `AuthController.php`, no método `login()`, acrescentar:

```php
return response()->json([
    'access_token' => $token,
    'user' => array_merge($user->toArray(), [
        'permissions' => $user->getAllPermissions()->pluck('name')->toArray()
    ])
]);
```

---

## 3. Limpeza dos HTMLs existentes — O que remover

Em cada página protegida (dashboard.html, amostras.html, etc.), **remover**:

### ❌ Remover: o bloco `<aside>` inteiro
```html
<!-- REMOVER TUDO ISTO: -->
<aside id="sidebar" class="...">
    ...
</aside>
```

### ❌ Remover: chamadas manuais a `toggleSidebar()` inline (se existirem)

### ❌ Remover: estilos `.nav-item` e `.active` inline (agora em sidebar.js)

---

## 4. O que adicionar em cada HTML protegido

### 4a. No `<head>` — Aplicar tema antes do render (evitar flash)
```html
<head>
    ...
    <!-- TEMA: aplicar ANTES do Tailwind para evitar flash branco/escuro -->
    <script>
        (function() {
            var s = localStorage.getItem('biobank_theme');
            var p = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (s ? s === 'dark' : p) document.documentElement.classList.add('dark');
            else document.documentElement.classList.remove('dark');
        })();
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <!-- configuração tailwind... -->
</head>
```

### 4b. No `<body>` — Substituir `<aside>` por um contentor vazio
```html
<body class="bg-white dark:bg-dark-bg text-gray-900 dark:text-dark-text ...">

    <div class="flex h-screen overflow-hidden">

        <!-- ✅ NOVO: contentor da sidebar (preenchido por sidebar.js) -->
        <div id="sidebar-container"></div>

        <!-- Conteúdo principal (sem alterações) -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- header, main, etc. -->
        </div>
    </div>

    <!-- Scripts: auth.js ANTES de sidebar.js -->
    <script src="auth.js"></script>
    <script src="sidebar.js"></script>
    <!-- script da página específica... -->
</body>
```

---

## 5. Proteger botões de ação — 3 formas

### Forma A — Atributo declarativo (recomendado, zero código)
Adicionar `data-permission="<permissão>"` ao elemento HTML.
O `sidebar.js` esconde-o automaticamente no `DOMContentLoaded`.

```html
<button data-permission="samples.create" onclick="openModalCriar()">
    Registar Amostra
</button>

<button data-permission="samples.delete" onclick="deleteSample(id)">
    Eliminar
</button>

<button data-permission="users.manage" href="utilizadores.html">
    Gerir Utilizadores
</button>
```

### Forma B — JavaScript imperativo
```javascript
document.addEventListener('DOMContentLoaded', () => {
    if (!hasPermission('samples.create')) {
        document.getElementById('btnRegistar').style.display = 'none';
    }
    if (!hasPermission('samples.delete')) {
        document.querySelectorAll('.btn-delete').forEach(b => b.style.display = 'none');
    }
});
```

### Forma C — Renderização condicional dinâmica
```javascript
function renderActionButtons(sampleId) {
    return `
        ${hasPermission('samples.edit')   ? `<button onclick="editSample(${sampleId})">Editar</button>` : ''}
        ${hasPermission('samples.delete') ? `<button onclick="deleteSample(${sampleId})">Eliminar</button>` : ''}
    `;
}
```

---

## 6. Permissões disponíveis

| Permissão           | Controla                                      |
|---------------------|-----------------------------------------------|
| `dashboard.view`    | Link Dashboard na sidebar                     |
| `samples.view`      | Link Amostras na sidebar + acesso à lista     |
| `samples.create`    | Botão "Registar Amostra"                      |
| `samples.edit`      | Botão "Editar" em amostras                    |
| `samples.delete`    | Botão "Eliminar" em amostras                  |
| `freezers.view`     | Link Geleiras na sidebar                      |
| `freezers.manage`   | Criar/editar/eliminar geleiras e containers   |
| `processing.view`   | Link Processamento na sidebar                 |
| `processing.create` | Criar/editar processamentos                   |
| `equipment.view`    | Link Equipamentos na sidebar                  |
| `equipment.manage`  | Criar/editar/eliminar equipamentos            |
| `reports.view`      | Link Relatórios na sidebar                    |
| `users.manage`      | Link Utilizadores na sidebar + CRUD users     |
| `settings.view`     | Link Configurações na sidebar                 |

> **Administrador:** tem sempre acesso a tudo, independentemente das permissões.

---

## 7. API pública de sidebar.js

```javascript
// Verificar permissão simples
hasPermission('samples.create')          // → boolean

// Verificar múltiplas (todas necessárias)
hasAllPermissions('samples.edit', 'samples.delete')  // → boolean

// Verificar múltiplas (basta uma)
hasAnyPermission('samples.view', 'processing.view')  // → boolean

// Alternar sidebar (colapsar/expandir)
toggleSidebar()

// Alternar tema claro/escuro
toggleTheme()
```

---

## 8. Exemplo mínimo de página protegida

```html
<!DOCTYPE html>
<html lang="pt-PT" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amostras — Biobanco MHN</title>

    <!-- Aplicar tema antes do render -->
    <script>
        (function() {
            var s = localStorage.getItem('biobank_theme');
            var p = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (s ? s === 'dark' : p) document.documentElement.classList.add('dark');
            else document.documentElement.classList.remove('dark');
        })();
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: {
                uem: { green: '#009739', yellow: '#FFD100', red: '#E4002B', blue: '#005A87' },
                dark: { bg: '#0f172a', card: '#1e293b', text: '#f1f5f9', muted: '#94a3b8' }
            }}}
        }
    </script>
</head>

<body class="bg-slate-100 dark:bg-dark-bg text-gray-900 dark:text-dark-text min-h-screen antialiased">
<div class="flex h-screen overflow-hidden">

    <!-- Sidebar injetada automaticamente pelo sidebar.js -->
    <div id="sidebar-container"></div>

    <!-- Conteúdo principal -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <main class="flex-1 overflow-y-auto p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold">Amostras</h2>
                <!-- Botão protegido declarativamente -->
                <button data-permission="samples.create"
                        class="bg-uem-green text-white px-4 py-2 rounded-xl font-semibold">
                    + Registar Amostra
                </button>
            </div>
            <!-- ... conteúdo ... -->
        </main>
    </div>
</div>

<script src="auth.js"></script>   <!-- sempre antes de sidebar.js -->
<script src="sidebar.js"></script>
</body>
</html>
```
