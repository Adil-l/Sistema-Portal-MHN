# BioBanco MHN — Execução em Docker

Stack self-contained (não precisa de MySQL/PHP instalados no host):

| Serviço  | Imagem              | Função                                   | Porta host |
|----------|---------------------|------------------------------------------|------------|
| `db`     | mariadb:11          | Base de dados (volume persistente)       | —          |
| `app`    | build `Dockerfile`  | Laravel (PHP-FPM 8.4 + queue worker)     | —          |
| `nginx`  | nginx:1.27-alpine   | API Laravel + painel admin               | **8000**   |
| `portal` | php:8.4-cli-alpine  | Portal público (consome a API via cURL)  | **4000**   |

## Pré-requisitos
- Docker + Docker Compose v2 (`docker compose ...`).

## Primeiro arranque
A partir da pasta `biobanco-api/`:

```bash
./docker/start.sh
```

O script: constrói as imagens, sobe os containers, espera o MariaDB ficar
saudável, corre as migrações e os seeders (permissões + admin + dados de
exemplo).

### Acessos
- **API + painel admin:** http://localhost:8000
- **Portal público:** http://localhost:4000
- **Login admin:** `suchy` / `admin123`

## Comandos úteis
```bash
docker compose up -d          # subir (depois do 1.º arranque)
docker compose down           # parar (mantém a base de dados)
docker compose down -v        # parar e APAGAR a base de dados (volume db_data)
docker compose logs -f app    # ver logs da app
docker compose exec app php artisan migrate   # correr artisan no container
```

## Configuração
- **API:** variáveis em [`.env.docker`](.env.docker) (carregado via `env_file`,
  tem precedência sobre o `.env` montado). `DB_HOST=db` aponta para o container
  MariaDB. A `APP_KEY` já vem definida.
- **Portal:** [`../biobanco/.env.docker`](../biobanco/.env.docker), montado como
  `.env` no container. `API_BASE_URL=http://nginx/api` (rede interna) e
  `STORAGE_BASE_URL=http://localhost:8000/storage` (carregado pelo browser).

## Notas
- **E-mail:** por omissão `MAIL_MAILER=log` (sem segredos). Para SMTP real,
  preencher `MAIL_*` em `.env.docker`.
- **Credenciais da BD** (`biobanco` / `biobanco_secret`, root `root_secret`):
  definidas no `docker-compose.yml` (serviço `db`) e em `.env.docker`. Alterar
  ambas em conjunto para produção.
- `APP_ENV=production` / `APP_DEBUG=false` por omissão. Para depurar, mudar em
  `.env.docker` e reiniciar (`docker compose up -d`).
