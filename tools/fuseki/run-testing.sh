#!/usr/bin/env bash
#
# Menjalankan Apache Jena Fuseki KHUSUS PENGUJIAN.
# Instance ini terpisah dari produksi: port, direktori TDB2, PID file, dan log berbeda.
# Script ini menolak secara eksplisit bila FUSEKI_DATA mengarah ke TDB2 produksi.
#
# Pemakaian:
#   ./tools/fuseki/run-testing.sh start|stop|status
#
# Variabel lingkungan (opsional):
#   FUSEKI_PORT    default 3031
#   FUSEKI_DATA    default storage/fuseki-testing/pao_test
#   FUSEKI_LOG     default storage/logs/fuseki-testing.log
#   FUSEKI_DATASET default pao_test
#
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT"

PORT="${FUSEKI_PORT:-3031}"
DATA="${FUSEKI_DATA:-$ROOT/storage/fuseki-testing/pao_test}"
LOG="${FUSEKI_LOG:-$ROOT/storage/logs/fuseki-testing.log}"
DATASET="${FUSEKI_DATASET:-pao_test}"
PID_FILE="$ROOT/storage/fuseki-testing/fuseki.pid"
PRODUCTION_DATA="$ROOT/storage/fuseki/pao"
PRODUCTION_PID="$ROOT/storage/fuseki/fuseki.pid"

case "$DATA" in
    "$PRODUCTION_DATA"|"$PRODUCTION_DATA"/*)
        echo "[fuseki-testing] DITOLAK: FUSEKI_DATA mengarah ke TDB2 produksi." >&2
        exit 2
        ;;
esac

if [[ "$PID_FILE" == "$PRODUCTION_PID" ]]; then
    echo "[fuseki-testing] DITOLAK: PID file instance pengujian sama dengan produksi." >&2
    exit 2
fi

CMD="${1:-start}"
CP_FILE="$ROOT/tools/fuseki/target/classpath.txt"

build_classpath() {
    if [[ ! -f "$CP_FILE" ]]; then
        echo "[fuseki-testing] Menyiapkan classpath Apache Jena..."
        mvn -q -f "$ROOT/tools/fuseki/pom.xml" dependency:build-classpath \
            -Dmdep.outputFile=target/classpath.txt -DincludeScope=runtime
    fi
}

is_running() {
    [[ -f "$PID_FILE" ]] && kill -0 "$(cat "$PID_FILE")" 2>/dev/null
}

start() {
    if is_running; then
        echo "[fuseki-testing] Sudah berjalan (PID $(cat "$PID_FILE")) di port $PORT."
        return 0
    fi

    build_classpath
    mkdir -p "$DATA" "$(dirname "$LOG")" "$(dirname "$PID_FILE")"

    echo "[fuseki-testing] Dataset '$DATASET', port $PORT, TDB2 $DATA"
    setsid nohup java -cp "$(cat "$CP_FILE")" \
        org.apache.jena.fuseki.main.cmds.FusekiMainCmd \
        --localhost --port "$PORT" --tdb2 --loc "$DATA" --update --ping \
        "/$DATASET" >"$LOG" 2>&1 < /dev/null &
    echo $! > "$PID_FILE"

    for _ in $(seq 1 120); do
        if curl -fsS "http://127.0.0.1:$PORT/\$/ping" >/dev/null 2>&1; then
            echo "[fuseki-testing] Siap (PID $(cat "$PID_FILE"))."
            return 0
        fi
        sleep 0.25
    done

    echo "[fuseki-testing] Gagal start; lihat $LOG" >&2
    return 1
}

stop() {
    if ! is_running; then
        echo "[fuseki-testing] Tidak berjalan."
        rm -f "$PID_FILE"
        return 0
    fi

    local pid
    pid="$(cat "$PID_FILE")"
    kill "$pid" 2>/dev/null || true

    for _ in $(seq 1 40); do
        kill -0 "$pid" 2>/dev/null || break
        sleep 0.25
    done

    rm -f "$PID_FILE"
    echo "[fuseki-testing] Dihentikan."
}

status() {
    if is_running; then
        echo "[fuseki-testing] Berjalan (PID $(cat "$PID_FILE")) di port $PORT."
    else
        echo "[fuseki-testing] Tidak berjalan."
        return 1
    fi
}

case "$CMD" in
    start) start ;;
    stop) stop ;;
    status) status ;;
    *) echo "Pemakaian: $0 {start|stop|status}" >&2; exit 2 ;;
esac
