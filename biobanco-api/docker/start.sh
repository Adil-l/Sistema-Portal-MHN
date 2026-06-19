#!/usr/bin/env bash
# ============================================================
#  docker/start.sh — Arranque do BioBanco MHN em Docker
#  Uso (a partir de biobanco-api/):  ./docker/start.sh
#
#  O container "app" trata sozinho de esperar a BD, migrar e
#  semear (entrypoint). Este script apenas constrói e sobe a stack.
# ============================================================
set -e
cd "$(dirname "$0")/.."

echo "▶ A construir e subir a stack..."
docker compose up -d --build

echo "▶ A aguardar a aplicação responder..."
until [ "$(curl -s -m4 -o /dev/null -w '%{http_code}' http://localhost:8000/api/portal/home 2>/dev/null)" = "200" ]; do
  printf '.'
  sleep 2
done

echo ""
echo "✅ BioBanco MHN no ar:"
echo "   • API + painel admin : http://localhost:8000"
echo "   • Portal público      : http://localhost:4000"
echo "   • Login admin         : suchy / admin123"
echo ""
echo "ℹ  Parar:        docker compose down"
echo "ℹ  Apagar a BD:  docker compose down -v"
echo "ℹ  Logs da app:  docker compose logs -f app"
