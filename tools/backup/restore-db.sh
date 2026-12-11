#!/usr/bin/env bash
set -euo pipefail

# Restore PostgreSQL custom-format dump. DANGEROUS: will overwrite target DB objects.
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT"

if [[ $# -lt 1 ]]; then
  echo "Pemakaian: $0 <file.dump> [--create]" >&2
  exit 2
fi

DUMP="$1"
MODE="${2:-}"
if [[ ! -f "$DUMP" ]]; then
  echo "File dump tidak ditemukan: $DUMP" >&2
  exit 1
fi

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

export PGPASSWORD="$DB_PASSWORD"
if [[ "$MODE" == "--create" ]]; then
  createdb -h "$DB_HOST" -p "$DB_PORT" -U "$DB_USERNAME" "$DB_DATABASE" || true
fi
pg_restore -h "$DB_HOST" -p "$DB_PORT" -U "$DB_USERNAME" -d "$DB_DATABASE" --clean --if-exists "$DUMP"
unset PGPASSWORD

echo "Restore PostgreSQL selesai: $DB_DATABASE <= $DUMP"
