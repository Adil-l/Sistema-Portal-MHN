# BioBanco MHN — Instruções do Sistema

Guia único para executar, manter e entender o sistema do Biobanco do
Museu Nacional de História Natural de Moçambique.

---

## 1. Arquitetura

| Componente | Stack | Função |
|---|---|---|
| `biobanco-api/` | Laravel 12 + Sanctum + spatie/permission | API + painel administrativo |
| `biobanco/` | PHP puro + Tailwind | Portal público (consome a API por cURL) |
| Base de dados | MySQL/MariaDB | Partilhada (a API escreve; o portal lê via API) |

- **Painel admin:** servido pela API (`biobanco-api/public`), entra em `dashboard.html`.
- **Portal público:** site institucional (`biobanco/`), notícias/amostras/galeria/artigos/contacto.

---

## 2. Executar com Docker (recomendado)

Pré-requisito: **Docker** + **Docker Compose v2**. Numa máquina sem Docker,
no macOS dá para usar o **Colima** (`brew install colima docker docker-compose && colima start`).

A partir de `biobanco-api/`:

```bash
docker compose up -d --build
```

É só isto. O container `app` **espera a BD, migra e semeia sozinho** (entrypoint).
Para um atalho com verificação e URLs: `./docker/start.sh`.

| Serviço | URL |
|---|---|
| Painel admin + API | http://localhost:8000 |
| Portal público | http://localhost:4000 |

Serviços do compose: `db` (MariaDB 11, volume `db_data`), `app` (PHP-FPM 8.4 + worker), `nginx`, `portal`.

### Comandos Docker úteis
```bash
docker compose ps                 # estado
docker compose logs -f app        # logs da API
docker compose down               # parar (mantém os dados)
docker compose down -v            # parar e APAGAR a base de dados
docker compose up -d              # subir de novo
docker compose exec app php artisan <cmd>   # artisan no container
```

### Reset limpo da base de dados (dados de demonstração)
```bash
docker compose down -v && docker compose up -d   # BD nova + seed automático
```

---

## 3. Executar nativamente (sem Docker)

Requer PHP 8.2+, Composer e MySQL/MariaDB.

```bash
# API
cd biobanco-api
composer install
cp .env.example .env && php artisan key:generate   # configurar DB_* no .env
php artisan migrate --seed
php artisan storage:link
php artisan serve --port=8000

# Portal (noutro terminal)
cd biobanco
# configurar API_BASE_URL/STORAGE_BASE_URL no .env (ver .env.example)
php -S localhost:4000 index.php
```

> O parser de `.env` do portal aceita tanto `DB_USERNAME/DB_PASSWORD` (Laravel)
> como `DB_USER/DB_PASS`.

---

## 4. Credenciais (seed)

| Utilizador | Login | Senha | Perfil |
|---|---|---|---|
| Suchy Zucule | `suchy` | `admin123` | Administrador (todas as permissões) |
| Técnico de Lab | `tecnico.laboratorio` | `tech123` | Acesso limitado |

---

## 5. Configuração

- **API (Docker):** `biobanco-api/.env.docker` (carregado via `env_file`; tem
  precedência sobre o `.env`). `DB_HOST=db`. `APP_KEY` já definida. `MAIL_MAILER=log`.
- **Portal (Docker):** `biobanco/.env.docker` (montado como `.env`). `API_BASE_URL=http://nginx/api`
  (rede interna) e `STORAGE_BASE_URL=http://localhost:8000/storage` (browser).
- **Native:** `biobanco-api/.env` e `biobanco/.env`.

---

## 6. Resolução de problemas

| Sintoma | Causa / Solução |
|---|---|
| Botão do painel "não faz nada" depois de uma alteração | JS está embutido no HTML e é cacheado → **hard refresh** (Cmd/Ctrl+Shift+R). |
| Alterei um `.php` e não reflete | OPcache no container → `docker compose restart app`. |
| `502 Bad Gateway` logo após reiniciar | php-fpm ainda a subir; aguarde alguns segundos. |
| Quero apagar dados de teste | `docker compose down -v && docker compose up -d`. |
| MySQL local recusa ligação (nativo) | Confirme `DB_USERNAME/DB_PASSWORD` no `.env` e que a BD `biobanco` existe. |
| E-mail não envia | Por omissão `MAIL_MAILER=log` (escreve em `storage/logs`). Configure SMTP em `.env.docker` para envio real. |

---

## 7. Registo de correções aplicadas (auditoria)

> Causa-raiz recorrente: **redesenhos removeram elementos/campos, mas o código continuou
> a referenciá-los sem proteção** — no frontend dava `TypeError` (botão morto) e no backend
> `Undefined array key` / truncamento de coluna (erro 500). Solução transversal: **acesso
> defensivo** (`?.` no JS, `?? null` no PHP) e **valores/colunas consistentes**.

### Funcionalidade
- **Slot/Rack = 1 amostra:** validação no `SampleController` (store/update) — só bloqueia containers `slot`/`rack`; cacifo/gaveta/caixa continuam a agrupar. Mensagem 422 amigável.
- **Código de barras estático removido** do modal de arrumação (`amostras.html`, `amostrasAntigo.html`), mantendo o código de laboratório.

### Segurança
- **Backdoor removido:** rota `GET /api/create-admin-user` (criava admin/admin123) e o respetivo controller foram eliminados.
- **`/api/search`** passou a exigir `permission:samples.view` (antes qualquer autenticado).
- **Segredos:** criado `biobanco/.env.example`; Docker usa `MAIL_MAILER=log` (sem credenciais). **Recomenda-se rotacionar** a `APP_KEY` e a app-password do Gmail que vieram no `.env` original.

### Correções de bugs
| Onde | Problema | Correção |
|---|---|---|
| `samples_search.php` + `PublicPortalController::samples` | busca pública usava PDO direto, ignorava a visibilidade e tinha credenciais erradas | passou a usar a API (`/portal/samples?q=&type=`) que respeita a visibilidade |
| `config/db.php` | lia `DB_USER/DB_PASS`, mas o `.env` define `DB_USERNAME/DB_PASSWORD` | aceita ambos |
| `LoanController::notify` | `diffInDays` mudou de sinal/tipo no Carbon 3 | cálculo independente da versão |
| `SampleVisibilityController` | `showPublic()` chamava método inexistente; `possible_fields` desatualizado | método removido; flags alinhadas (incl. `sex`/`age`/`provider`) |
| `PublicPortalController::serializeSample` | `sex`/`age`/`provider` nunca apareciam no modo granular | flags adicionadas |
| `PublicPortalController::contact` | ramo de assunto inalcançável | corrigido com `match()` |
| `index.php` | `<img>` malformado (atributo `alt` colado) | corrigido |
| `website.html` (galeria) | "Adicionar Álbum"/"Adicionar imagens" não abriam (lia `.value` de elemento removido) | acesso protegido |
| `website.html` (`openModal`) | modal de upload abria **atrás** do modal de álbum | `openModal` tornado exclusivo (exceto confirmação) |
| `NewsController` | criar/editar notícia **sem subtítulo** → 500 | `$validated['subtitle'] ?? null` |
| `UserController` | criar/editar utilizador **sem data de expiração** → 500 | `$validated['expires_at'] ?? null` |
| `contact_requests.type` | era `enum('agendamento','pedido')`; o formulário público enviava "Pedido de Informação" → **500** (truncamento, só no MySQL) | coluna → `varchar(50)`; valores canónicos `agendamento`/`pedido`/`amostra`; `contact()` e `InboxController` alinhados |
| `routes/api.php` | faltava `GET /freezers/{freezer}` (o `show` existia) | rota adicionada |
| `SearchController` | só lia `query`; alguns clientes enviam `q` | aceita ambos |

### Infraestrutura
- **Docker self-contained:** adicionado serviço **MariaDB** (volume persistente) e serviço do **portal público**; `entrypoint.sh` espera a BD, migra e semeia automaticamente.
- `.env.docker` completos (API e portal); `openModal` e validações tornadas robustas.

---

## 8. Pendências / recomendações
- **Páginas legadas** não usadas (fora do menu): `biobanco.html` e `amostrasAntigo.html`. Podem ser removidas.
- **Produção:** trocar as senhas do MariaDB (`biobanco_secret`/`root_secret`) no `docker-compose.yml` + `.env.docker`, manter `APP_DEBUG=false` e configurar SMTP real.
- **Rotacionar** `APP_KEY` e credenciais de e-mail que circularam no repositório.
