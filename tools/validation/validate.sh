#!/usr/bin/env bash
#
# Validasi ontologi PAO dan data RDF sintetis menggunakan Apache Jena
# (riot, shacl, arq). Script ini tidak memerlukan Fuseki.
#
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT"

CP_FILE="tools/validation/target/classpath.txt"
if [[ ! -f "$CP_FILE" ]]; then
    echo "[validation] Menyiapkan classpath Jena..."
    mvn -q -f tools/validation/pom.xml dependency:build-classpath \
        -Dmdep.outputFile=target/classpath.txt -DincludeScope=runtime
fi
CP="$(cat "$CP_FILE")"

TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT

run() { java -cp "$CP" "$@"; }

echo "[validation] 1/5 Memeriksa sintaks Turtle..."
run riotcmd.riot --validate ontology/population-administration.ttl \
    ontology/population-shapes.ttl ontology/synthetic-individuals.ttl \
    ontology/fixtures/invalid-document.ttl

echo "[validation] 2/5 Memeriksa kesetaraan OWL (RDF/XML) dan Turtle..."
run riotcmd.riot --syntax=turtle --output=N-Triples \
    ontology/population-administration.ttl 2>/dev/null | sort > "$TMP/ontology-ttl.nt"
run riotcmd.riot --syntax=rdfxml --output=N-Triples \
    ontology/population-administration.owl 2>/dev/null | sort > "$TMP/ontology-owl.nt"
if ! diff -q "$TMP/ontology-ttl.nt" "$TMP/ontology-owl.nt" >/dev/null; then
    echo "[validation] GAGAL: population-administration.owl tidak setara dengan .ttl" >&2
    diff "$TMP/ontology-ttl.nt" "$TMP/ontology-owl.nt" >&2 || true
    exit 1
fi

echo "[validation] 3/5 Menggabungkan ontologi untuk target SHACL..."
run riotcmd.riot --syntax=turtle --output=Turtle \
    ontology/population-administration.ttl ontology/population-shapes.ttl \
    > "$TMP/shapes.ttl" 2>/dev/null
run riotcmd.riot --syntax=turtle --output=Turtle \
    ontology/population-administration.ttl ontology/synthetic-individuals.ttl \
    > "$TMP/data.ttl" 2>/dev/null
run riotcmd.riot --syntax=turtle --output=Turtle \
    ontology/population-administration.ttl ontology/fixtures/invalid-document.ttl \
    > "$TMP/data-invalid.ttl" 2>/dev/null

echo "[validation] 4/5 Menjalankan SHACL pada data sintetis (harus conforms)..."
VALID_REPORT="$(run shacl.shacl validate --shapes "$TMP/shapes.ttl" --data "$TMP/data.ttl" --text 2>/dev/null)"
if [[ "$VALID_REPORT" != *"Conforms"* ]]; then
    echo "[validation] GAGAL: data sintetis tidak memenuhi SHACL." >&2
    echo "$VALID_REPORT" >&2
    exit 1
fi

echo "[validation]     Menjalankan SHACL pada fixture invalid (harus violation)..."
INVALID_REPORT="$(run shacl.shacl validate --shapes "$TMP/shapes.ttl" --data "$TMP/data-invalid.ttl" --text 2>/dev/null || true)"
if [[ "$INVALID_REPORT" == *"Conforms"* && "$INVALID_REPORT" != *"Node="* ]]; then
    echo "[validation] GAGAL: fixture invalid tidak terdeteksi oleh SHACL." >&2
    exit 1
fi

echo "[validation] 5/5 Menjalankan query SPARQL contoh..."
for query in ontology/queries/*.rq; do
    run arq.query --data "$TMP/data.ttl" --query "$query" --results=tsv >/dev/null
    echo "[validation]     OK: $query"
done

echo "[validation] SEMUA VALIDASI LULUS."
