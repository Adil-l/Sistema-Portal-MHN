#!/bin/sh
# ============================================================
#  Entrypoint do container "app" (Laravel).
#  Espera a base de dados, migra, semeia (só se estiver vazia)
#  e arranca o supervisord (php-fpm + worker de filas).
#  Torna o "docker compose up -d" totalmente self-contained.
# ============================================================
set -e

echo "[entrypoint] A aguardar a base de dados em ${DB_HOST}:${DB_PORT}..."
i=0
until php -r "try { new PDO('mysql:host='.getenv('DB_HOST').';port='.getenv('DB_PORT'), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); } catch (Throwable \$e) { exit(1); }" 2>/dev/null; do
  i=$((i+1))
  if [ "$i" -gt 60 ]; then
    echo "[entrypoint] Base de dados indisponível após 120s. A abortar." >&2
    exit 1
  fi
  sleep 2
done
echo "[entrypoint] Base de dados disponível."

echo "[entrypoint] A correr migrações..."
php artisan migrate --force

# Semear apenas quando a base ainda não tem utilizadores (evita apagar dados em reinícios).
USERS=$(php artisan tinker --execute="echo \Illuminate\Support\Facades\Schema::hasTable('users') ? \App\Models\User::count() : 0;" 2>/dev/null | grep -oE '[0-9]+' | tail -1)
if [ "${USERS}" = "0" ]; then
  echo "[entrypoint] Base vazia — a semear dados iniciais (admin: suchy/admin123)..."
  php artisan db:seed --force || true
else
  echo "[entrypoint] Base já tem ${USERS} utilizador(es) — seeding ignorado."
fi

php artisan storage:link 2>/dev/null || true

echo "[entrypoint] Pronto. A iniciar serviços..."
exec "$@"
