#!/usr/bin/env bash
#
# Menjalankan Apache Jena Fuseki secara native untuk dataset PAO.
# Server hanya mendengarkan localhost dan tidak boleh diekspos publik (SDD 12.2).
#
# Pemakaian:
#   ./tools/fuseki/run.sh start    # jalankan server (default port 3030)
#   ./tools/fuseki/run.sh stop     # hentikan server
#   ./tools/fuseki/run.sh status   # cek status
#
# Variabel lingkungan:
#   FUSEKI_PORT   port HTTP (default 3030)
#   FUSEKI_DATA   direktori TDB2 (default storage/fuseki/pao)
#   FUSEKI_LOG    berkas log (default storage/logs/fuseki.log)
#
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT"

PORT="${FUSEKI_PORT:-3030}"
DATA="${FUSEKI_DATA:-$ROOT/storage/fuseki/pao}"
LOG="${FUSEKI_LOG:-$ROOT/storage/logs/fuseki.log}"
PID_FILE="$ROOT/storage/fuseki/fuseki.pid"
DATASET="pao"
CMD="${1:-start}"

CP_FILE="$ROOT/tools/fuseki/target/classpath.txt"

build_classpath() {
    if [[ ! -f "$CP_FILE" ]]; then
        echo "[fuseki] Menyiapkan classpath Apache Jena..."
        mvn -q -f "$ROOT/tools/fuseki/pom.xml" dependency:build-classpath \
            -Dmdep.outputFile=target/classpath.txt -DincludeScope=runtime
    fi
}

is_running() {
    [[ -f "$PID_FILE" ]] && kill -0 "$(cat "$PID_FILE")" 2>/dev/null
}

start() {
    if is_running; then
        echo "[fuseki] Sudah berjalan (PID $(cat "$PID_FILE")) di port $PORT."
        return 0
    fi

    build_classpath
    mkdir -p "$DATA" "$(dirname "$LOG")" "$ROOT/storage/fuseki"

    echo "[fuseki] Menjalankan dataset '$DATASET' di http://127.0.0.1:$PORT/$DATASET"
    nohup java -cp "$(cat "$CP_FILE")" \
        org.apache.jena.fuseki.main.cmds.FusekiMainCmd \
        --localhost --port "$PORT" --tdb2 --loc "$DATA" --update --ping \
        "/$DATASET" >"$LOG" 2>&1 &
    echo $! > "$PID_FILE"

    for _ in $(seq 1 40); do
        if curl -fsS "http://127.0.0.1:$PORT/\$/ping" >/dev/null 2>&1; then
            echo "[fuseki] Siap (PID $(cat "$PID_FILE"))."
            return 0
        fi
        sleep 0.25
    done

    echo "[fuseki] Gagal start; lihat $LOG" >&2
    return 1
}

stop() {
    if ! is_running; then
        echo "[fuseki] Tidak berjalan."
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
    echo "[fuseki] Dihentikan."
}

status() {
    if is_running; then
        echo "[fuseki] Berjalan (PID $(cat "$PID_FILE")) di port $PORT."
    else
        echo "[fuseki] Tidak berjalan."
        return 1
    fi
}

case "$CMD" in
    start) start ;;
    stop) stop ;;
    status) status ;;
    *)
        echo "Pemakaian: $0 {start|stop|status}" >&2
        exit 2
        ;;
esac
