#!/usr/bin/env bash
set -euo pipefail

# Backup PostgreSQL (native). Reads DB_* from .env when present.
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT"

if [[ -f .env ]]; then
  set -a; # shellcheck disable=SC1091
  source <(grep -E '^(DB_HOST|DB_PORT|DB_DATABASE|DB_USERNAME|DB_PASSWORD)=' .env | sed 's/\r$//')
  set +a
fi

: "${DB_HOST:=127.0.0.1}"
: "${DB_PORT:=5432}"
: "${DB_DATABASE:=pao}"
: "${DB_USERNAME:=pao}"
: "${DB_PASSWORD:=}"

OUT_DIR="${1:-$ROOT/storage/backups/postgres}"
mkdir -p "$OUT_DIR"
STAMP="$(date +%Y%m%d-%H%M%S)"
FILE="$OUT_DIR/${DB_DATABASE}-${STAMP}.dump"

export PGPASSWORD="$DB_PASSWORD"
pg_dump -h "$DB_HOST" -p "$DB_PORT" -U "$DB_USERNAME" -Fc -f "$FILE" "$DB_DATABASE"
unset PGPASSWORD

echo "Backup PostgreSQL: $FILE"
