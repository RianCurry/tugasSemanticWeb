#!/usr/bin/env bash
#
# Pemeriksaan konsistensi dan inferensi ontologi PAO dengan HermiT.
# ABox Turtle dikonversi ke RDF/XML lebih dulu karena OWLAPI 3.x belum
# memiliki parser Turtle.
#
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT"

CLASS_IRI="${1:-http://example.org/pao#ElectronicIdentityCard}"
INDIVIDUAL_IRI="${2:-http://example.org/pao#document_001}"

CP_FILE="tools/validation/target/classpath.txt"
if [[ ! -f "$CP_FILE" ]]; then
    echo "[reasoner] Menyiapkan classpath Jena..."
    mvn -q -f tools/validation/pom.xml dependency:build-classpath \
        -Dmdep.outputFile=target/classpath.txt -DincludeScope=runtime
fi
CP="$(cat "$CP_FILE")"

TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT

echo "[reasoner] Mengonversi ABox sintetis ke RDF/XML..."
java -cp "$CP" riotcmd.riot --syntax=turtle --output=RDF/XML \
    ontology/synthetic-individuals.ttl > "$TMP/abox.owl" 2>/dev/null

echo "[reasoner] Menjalankan HermiT..."
mvn -q -f tools/reasoner/pom.xml compile exec:java \
    -Dexec.args="ontology/population-administration.owl $TMP/abox.owl $CLASS_IRI $INDIVIDUAL_IRI"
