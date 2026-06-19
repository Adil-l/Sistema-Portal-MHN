#!/bin/zsh
set -euo pipefail
ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
DATA_DIR="$ROOT_DIR/storage/dev-mariadb"
LOG_FILE="$ROOT_DIR/storage/logs/dev-mariadb.err"
SOCKET_FILE="/tmp/biobanco-mhn-mariadb.sock"
PID_FILE="/tmp/biobanco-mhn-mariadb.pid"
MYSQL_BIN="/opt/homebrew/opt/mariadb/bin/mariadbd"
INSTALL_BIN="/opt/homebrew/bin/mariadb-install-db"
BASEDIR="/opt/homebrew/opt/mariadb"

mkdir -p "$ROOT_DIR/storage/logs"

if [ ! -d "$DATA_DIR/mysql" ]; then
  rm -rf "$DATA_DIR"
  mkdir -p "$DATA_DIR"
  "$INSTALL_BIN" --no-defaults \
    --basedir="$BASEDIR" \
    --datadir="$DATA_DIR" \
    --auth-root-authentication-method=normal \
    --skip-test-db \
    --user="$(whoami)"
fi

if lsof -iTCP:3307 -sTCP:LISTEN >/dev/null 2>&1; then
  echo "MariaDB local já está activo em 127.0.0.1:3307"
  exit 0
fi

rm -f "$SOCKET_FILE" "$PID_FILE"
nohup "$MYSQL_BIN" --no-defaults \
  --basedir="$BASEDIR" \
  --datadir="$DATA_DIR" \
  --socket="$SOCKET_FILE" \
  --port=3307 \
  --bind-address=127.0.0.1 \
  --pid-file="$PID_FILE" \
  --log-error="$LOG_FILE" \
  --user="$(whoami)" >/dev/null 2>&1 &

sleep 2
if lsof -iTCP:3307 -sTCP:LISTEN >/dev/null 2>&1; then
  echo "MariaDB local iniciado em 127.0.0.1:3307"
else
  echo "Falha ao iniciar MariaDB local. Verifique $LOG_FILE" >&2
  exit 1
fi
