#!/bin/zsh
set -euo pipefail
PID_FILE="/tmp/biobanco-mhn-mariadb.pid"
if [ -f "$PID_FILE" ]; then
  kill "$(cat "$PID_FILE")" 2>/dev/null || true
  rm -f "$PID_FILE" /tmp/biobanco-mhn-mariadb.sock
  echo "MariaDB local terminado."
else
  pkill -f "mariadbd.*biobanco-api/storage/dev-mariadb" 2>/dev/null || true
  rm -f /tmp/biobanco-mhn-mariadb.sock
  echo "MariaDB local não tinha PID activo; limpeza concluída."
fi
