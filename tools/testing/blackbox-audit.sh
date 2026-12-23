#!/usr/bin/env bash
# Black-box audit scenarios against the isolated testing stack.
# Base URL, database and Fuseki instance must all be testing-only.
set -u

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT"

BASE="${BASE:-http://127.0.0.1:8000}"
DEMO_PASSWORD="${DEMO_PASSWORD:-password}"
ADMIN_EMAIL="${ADMIN_EMAIL:-admin@pao.test}"
ADMIN_PASSWORD="${ADMIN_PASSWORD:-PaoSemantic#Test2026!}"
SUPER_EMAIL="${SUPER_EMAIL:-superadmin@pao.test}"
RESEARCHER_EMAIL="${RESEARCHER_EMAIL:-researcher@pao.test}"
OPERATOR_EMAIL="${OPERATOR_EMAIL:-operator@pao.test}"
OUT="${OUT:-$ROOT/docs/testing/evidence/blackbox-results.tsv}"

WORK="$(mktemp -d)"
trap 'rm -rf "$WORK"' EXIT

printf 'No\tFitur\tSkenario\tDiharapkan\tAktual\tStatus\n' > "$OUT"
N=0
record() {
  N=$((N+1))
  local feature="$1" scenario="$2" expected="$3" actual="$4" status="$5"
  printf '%d\t%s\t%s\t%s\t%s\t%s\n' "$N" "$feature" "$scenario" "$expected" "$actual" "$status" >> "$OUT"
}
check_code() {
  local feature="$1" scenario="$2" expected="$3" actual="$4"
  if [[ "$actual" == "$expected" ]]; then
    record "$feature" "$scenario" "$expected" "$actual" "Berhasil"
  else
    record "$feature" "$scenario" "$expected" "$actual" "Gagal"
  fi
}
req() { curl -sS -o "$WORK/body" -w '%{http_code}' "$@"; }
contains() {
  local feature="$1" scenario="$2" needle="$3"
  if grep -qF -- "$needle" "$WORK/body"; then
    record "$feature" "$scenario" "mengandung:$needle" "ditemukan" "Berhasil"
  else
    record "$feature" "$scenario" "mengandung:$needle" "tidak ditemukan" "Gagal"
  fi
}
not_contains() {
  local feature="$1" scenario="$2" needle="$3"
  if grep -qF -- "$needle" "$WORK/body"; then
    record "$feature" "$scenario" "tidak mengandung:$needle" "ditemukan" "Gagal"
  else
    record "$feature" "$scenario" "tidak mengandung:$needle" "tidak ditemukan" "Berhasil"
  fi
}
login_web() {
  local jar="$1" email="$2" pass="$3" token
  curl -sS -c "$jar" -b "$jar" -o "$WORK/login.html" "$BASE/login"
  token="$(grep -oP 'name="_token" value="\K[^"]+' "$WORK/login.html" | head -1)"
  curl -sS -c "$jar" -b "$jar" -o /dev/null -w '%{http_code}' -X POST "$BASE/login" \
    --data-urlencode "_token=$token" --data-urlencode "email=$email" --data-urlencode "password=$pass"
}
api_login() {
  local email="$1" pass="$2" out="$3"
  curl -sS -o "$out" -w '%{http_code}' -X POST "$BASE/api/v1/auth/login" \
    -H 'Accept: application/json' --data-urlencode "email=$email" \
    --data-urlencode "password=$pass" --data-urlencode 'device_name=blackbox-audit'
}
token_from() { php -r '$d=json_decode(file_get_contents($argv[1]),true) ?: []; echo $d["data"]["token"]??"";' "$1"; }
page_token() {
  local jar="$1" path="$2"
  curl -sS -c "$jar" -b "$jar" -o "$WORK/page.html" "$BASE$path"
  grep -oP 'name="_token" value="\K[^"]+' "$WORK/page.html" | head -1
}
web_post() {
  local jar="$1" token="$2" path="$3"
  shift 3
  req -b "$jar" -c "$jar" -X POST "$BASE$path" --data-urlencode "_token=$token" "$@"
}

FIXTURE="$(DB_DATABASE=pao_test APP_ENV=testing php artisan tinker --execute='$p=\App\Models\Person::query()->first(); $d=\App\Models\Document::query()->first(); echo json_encode(["name"=>$p?->full_name,"birth"=>$p?->birth_date?->toDateString(),"mother"=>$p?->activeMotherRelationship?->relatedPerson?->full_name,"pref"=>$p?->person_reference,"doc"=>$d?->document_reference,"id"=>$d?->id]);' 2>/dev/null | tail -1)"
NAME="$(php -r '$d=json_decode($argv[1],true) ?: []; echo $d["name"]??"";' "$FIXTURE")"
BIRTH="$(php -r '$d=json_decode($argv[1],true) ?: []; echo $d["birth"]??"";' "$FIXTURE")"
PREF="$(php -r '$d=json_decode($argv[1],true) ?: []; echo $d["pref"]??"";' "$FIXTURE")"
DOC="$(php -r '$d=json_decode($argv[1],true) ?: []; echo $d["doc"]??"";' "$FIXTURE")"
DOCID="$(php -r '$d=json_decode($argv[1],true) ?: []; echo $d["id"]??"";' "$FIXTURE")"

echo "== Publik & health =="
check_code "Health" "GET /api/v1/health" 200 "$(req "$BASE/api/v1/health")"
contains "Health" "Status database ok" '"status":"ok"'
contains "Health" "Fuseki testing reachable" '"status":"reachable"'
check_code "Halaman utama" "GET / tanpa login" 200 "$(req "$BASE/")"
check_code "Halaman utama" "GET /login" 200 "$(req "$BASE/login")"
check_code "Autentikasi" "GET /dashboard tanpa login" 302 "$(req "$BASE/dashboard")"

echo "== Autentikasi =="
check_code "Autentikasi" "Login admin pengujian (web)" 302 "$(login_web "$WORK/admin.jar" "$ADMIN_EMAIL" "$ADMIN_PASSWORD")"
check_code "Autentikasi" "Login password salah" 302 "$(login_web "$WORK/wrong.jar" "$ADMIN_EMAIL" "password-salah")"
check_code "Autentikasi" "Login admin pengujian (API)" 200 "$(api_login "$ADMIN_EMAIL" "$ADMIN_PASSWORD" "$WORK/admin-api.json")"
TOKEN="$(token_from "$WORK/admin-api.json")"
if [[ -n "$TOKEN" ]]; then record "Autentikasi" "Token API diterbitkan" "non-kosong" "non-kosong" "Berhasil"; else record "Autentikasi" "Token API diterbitkan" "non-kosong" "kosong" "Gagal"; fi
H=(-H "Authorization: Bearer $TOKEN" -H 'Accept: application/json')
check_code "Autentikasi" "GET /api/v1/auth/me" 200 "$(req "${H[@]}" "$BASE/api/v1/auth/me")"
check_code "Autentikasi" "Logout API" 200 "$(req "${H[@]}" -X POST "$BASE/api/v1/auth/logout")"
check_code "Autentikasi" "Token setelah logout ditolak" 401 "$(req "${H[@]}" "$BASE/api/v1/auth/me")"

echo "== Role & admin =="
check_code "Otorisasi" "Dashboard admin tanpa login" 302 "$(req "$BASE/admin/users")"
login_web "$WORK/op.jar" "$OPERATOR_EMAIL" "$DEMO_PASSWORD" >/dev/null
check_code "Otorisasi" "Operator ke /admin/users (sesi)" 403 "$(req -b "$WORK/op.jar" "$BASE/admin/users")"
check_code "Otorisasi" "Administrator ke /admin/users" 200 "$(req -b "$WORK/admin.jar" "$BASE/admin/users")"
check_code "Otorisasi" "Administrator ke /admin/audit-logs" 200 "$(req -b "$WORK/admin.jar" "$BASE/admin/audit-logs")"
login_web "$WORK/res.jar" "$RESEARCHER_EMAIL" "$DEMO_PASSWORD" >/dev/null
check_code "Otorisasi" "Researcher ke /admin/users" 403 "$(req -b "$WORK/res.jar" "$BASE/admin/users")"

echo "== Pencarian =="
PUBLIC_JAR="$WORK/public.jar"
PTOKEN="$(page_token "$PUBLIC_JAR" /search)"
check_code "Pencarian" "Public dua atribut valid" 200 "$(web_post "$PUBLIC_JAR" "$PTOKEN" /search --data-urlencode "full_name=$NAME" --data-urlencode "birth_date=$BIRTH")"
contains "Pencarian" "Hasil publik dua atribut" "Cocok penuh"
check_code "Pencarian" "Public lebih dari dua atribut" 200 "$(web_post "$PUBLIC_JAR" "$PTOKEN" /search --data-urlencode "full_name=$NAME" --data-urlencode "birth_date=$BIRTH" --data-urlencode "mother_name=Synthetic")"
check_code "Pencarian" "Public satu atribut" 302 "$(web_post "$PUBLIC_JAR" "$PTOKEN" /search --data-urlencode "full_name=$NAME")"
check_code "Pencarian" "Public atribut kosong" 302 "$(web_post "$PUBLIC_JAR" "$PTOKEN" /search)"
check_code "Pencarian" "Public data tidak ditemukan" 200 "$(web_post "$PUBLIC_JAR" "$PTOKEN" /search --data-urlencode "full_name=Nama Tidak Ada" --data-urlencode "birth_date=1900-01-01")"
contains "Pencarian" "Status tidak ditemukan" "Tidak ditemukan"
check_code "Pencarian" "Variasi huruf besar" 200 "$(web_post "$PUBLIC_JAR" "$PTOKEN" /search --data-urlencode "full_name=${NAME^^}" --data-urlencode "birth_date=$BIRTH")"
check_code "Pencarian" "Spasi berlebih" 200 "$(web_post "$PUBLIC_JAR" "$PTOKEN" /search --data-urlencode "full_name=  ${NAME}  " --data-urlencode "birth_date=$BIRTH")"
check_code "Pencarian" "Nama mirip" 200 "$(web_post "$PUBLIC_JAR" "$PTOKEN" /search --data-urlencode "full_name=${NAME:0:5}" --data-urlencode "birth_date=$BIRTH")"
check_code "Pencarian" "Kombinasi berbeda" 200 "$(web_post "$PUBLIC_JAR" "$PTOKEN" /search --data-urlencode "birth_date=$BIRTH" --data-urlencode "mother_name=Synthetic")"
check_code "Pencarian" "Public menolak identity_number (web)" 302 "$(web_post "$PUBLIC_JAR" "$PTOKEN" /search --data-urlencode "full_name=$NAME" --data-urlencode 'identity_number=1234567890123456')"

api_login "$OPERATOR_EMAIL" "$DEMO_PASSWORD" "$WORK/op-api.json" >/dev/null
OTOKEN="$(token_from "$WORK/op-api.json")"
OH=(-H "Authorization: Bearer $OTOKEN" -H 'Accept: application/json')
check_code "Pencarian" "Operator menerima identity_number (API)" 200 "$(req "${OH[@]}" -X POST "$BASE/api/v1/search/citizens" --data-urlencode 'identity_number=1234567890123456' --data-urlencode "full_name=$NAME")"
check_code "Pencarian" "Pencarian API tanpa login" 401 "$(req -H 'Accept: application/json' -X POST "$BASE/api/v1/search/citizens" --data-urlencode "full_name=$NAME" --data-urlencode "birth_date=$BIRTH")"
check_code "Pencarian" "Enrichment tersedia saat Fuseki hidup" 200 "$(req "${OH[@]}" -X POST "$BASE/api/v1/search/citizens" --data-urlencode "full_name=$NAME" --data-urlencode "birth_date=$BIRTH")"
contains "Pencarian" "Status semantik available" '"semantic":{"status":"available"'

echo "== Detail penduduk & dokumen =="
check_code "Detail penduduk" "Operator membuka detail" 200 "$(req -b "$WORK/op.jar" "$BASE/citizens/$PREF")"
check_code "Detail dokumen" "Operator membuka detail" 200 "$(req -b "$WORK/op.jar" "$BASE/documents/$DOC")"
contains "Detail dokumen" "Menampilkan referensi" "$DOC"
check_code "Detail dokumen" "Operator membuka riwayat" 200 "$(req -b "$WORK/op.jar" "$BASE/documents/$DOC/history")"
check_code "Detail dokumen" "Super Admin membuka detail" 200 "$(login_web "$WORK/sa.jar" "$SUPER_EMAIL" "$DEMO_PASSWORD" >/dev/null; req -b "$WORK/sa.jar" "$BASE/documents/$DOC")"
check_code "Detail dokumen" "Researcher ditolak" 403 "$(req -b "$WORK/res.jar" "$BASE/documents/$DOC")"
check_code "Detail dokumen" "API dokumen berdasarkan ID numerik" 200 "$(req "${OH[@]}" "$BASE/api/v1/documents/$DOCID")"
check_code "Detail dokumen" "ID dokumen dimanipulasi" 404 "$(req "${OH[@]}" "$BASE/api/v1/documents/not-a-reference")"
check_code "Detail dokumen" "ID penduduk dimanipulasi" 404 "$(req -b "$WORK/op.jar" "$BASE/citizens/not-a-reference")"

echo "== Keamanan =="
check_code "Keamanan" "Tanpa autentikasi ke API dokumen" 401 "$(req -H 'Accept: application/json' "$BASE/api/v1/documents/$DOC")"
check_code "Keamanan" "Injeksi SQL pada pencarian" 200 "$(req "${OH[@]}" -X POST "$BASE/api/v1/search/citizens" --data-urlencode "full_name=$NAME' OR 1=1 --" --data-urlencode "birth_date=$BIRTH")"
check_code "Keamanan" "Injeksi SPARQL pada pencarian" 200 "$(req "${OH[@]}" -X POST "$BASE/api/v1/search/citizens" --data-urlencode 'full_name=" } DELETE { ?s ?p ?o } WHERE {' --data-urlencode "birth_date=$BIRTH")"
check_code "Keamanan" "Endpoint SPARQL tidak terekspos" 404 "$(req -X POST "$BASE/api/v1/sparql" --data-urlencode 'query=DELETE WHERE { ?s ?p ?o }')"
check_code "Keamanan" "Respons API dokumen" 200 "$(req "${OH[@]}" "$BASE/api/v1/documents/$DOC")"
not_contains "Keamanan" "Nomor dokumen sensitif tidak bocor" '"document_number"'

echo "-----------------------------------------"
printf 'RESULT total=%d\n' "$N"
awk -F '\t' 'NR>1 {c[$6]++} END {for (k in c) print k "=" c[k]}' "$OUT"
