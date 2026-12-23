#!/usr/bin/env bash
#
# Blackbox smoke test untuk PAO Semantic (HTTP level, tanpa framework test).
# Prasyarat: aplikasi berjalan dan database sudah di-seed (Role + Reference + Synthetic).
#
# Pemakaian:
#   BASE=http://127.0.0.1:8000 ./tools/testing/blackbox.sh
#
# Variabel opsional: OPERATOR_EMAIL, ADMIN_EMAIL, RESEARCHER_EMAIL, DEMO_PASSWORD.
set -u

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$ROOT"

BASE="${BASE:-http://127.0.0.1:8000}"
OPERATOR_EMAIL="${OPERATOR_EMAIL:-operator@pao.test}"
ADMIN_EMAIL="${ADMIN_EMAIL:-admin@pao.test}"
RESEARCHER_EMAIL="${RESEARCHER_EMAIL:-researcher@pao.test}"
DEMO_PASSWORD="${DEMO_PASSWORD:-password}"

WORK="$(mktemp -d)"
trap 'rm -rf "$WORK"' EXIT
PASS=0; FAIL=0

ok(){ PASS=$((PASS+1)); printf 'PASS  %s\n' "$1"; }
ko(){ FAIL=$((FAIL+1)); printf 'FAIL  %s (expected=%s got=%s)\n' "$1" "$2" "$3"; }
check(){ [[ "$3" == "$2" ]] && ok "$1" || ko "$1" "$2" "$3"; }
contains(){ grep -qF -- "$2" "$3" && ok "$1" || ko "$1" "contains:$2" "absent"; }
req(){ curl -sS -o "$WORK/body" -w '%{http_code}' "$@"; }

login_web(){ # jar email password
  local jar="$1" email="$2" pass="$3" token
  curl -sS -c "$jar" -b "$jar" -o "$WORK/login.html" "$BASE/login"
  token="$(grep -oP 'name="_token" value="\K[^"]+' "$WORK/login.html" | head -1)"
  curl -sS -c "$jar" -b "$jar" -o /dev/null -w '%{http_code}' -X POST "$BASE/login" \
    --data-urlencode "_token=$token" --data-urlencode "email=$email" --data-urlencode "password=$pass"
}

FIXTURE="$(php artisan tinker --execute='$p=\App\Models\Person::query()->first(); $d=\App\Models\Document::query()->first(); echo json_encode(["name"=>$p?->full_name,"birth"=>$p?->birth_date?->toDateString(),"pref"=>$p?->person_reference,"doc"=>$d?->document_reference,"id"=>$d?->id]);' 2>/dev/null | tail -1)"
NAME="$(php -r '$d=json_decode($argv[1],true) ?: []; echo $d["name"]??"";' "$FIXTURE")"
BIRTH="$(php -r '$d=json_decode($argv[1],true) ?: []; echo $d["birth"]??"";' "$FIXTURE")"
PREF="$(php -r '$d=json_decode($argv[1],true) ?: []; echo $d["pref"]??"";' "$FIXTURE")"
DOC="$(php -r '$d=json_decode($argv[1],true) ?: []; echo $d["doc"]??"";' "$FIXTURE")"
DOCID="$(php -r '$d=json_decode($argv[1],true) ?: []; echo $d["id"]??"";' "$FIXTURE")"

echo "== Public pages =="
check "GET /" 200 "$(req "$BASE/")"; contains "landing content" "PAO" "$WORK/body"
check "GET /login" 200 "$(req "$BASE/login")"
check "GET /dashboard (guest redirect)" 302 "$(req "$BASE/dashboard")"
check "GET /api/v1/health" 200 "$(req "$BASE/api/v1/health")"

echo "== Web login (operator) =="
J="$WORK/op.jar"
check "POST /login operator" 302 "$(login_web "$J" "$OPERATOR_EMAIL" "$DEMO_PASSWORD")"
check "GET /dashboard" 200 "$(req -b "$J" "$BASE/dashboard")"; contains "dashboard" "Ringkasan" "$WORK/body"
check "GET /search" 200 "$(req -b "$J" "$BASE/search")"
TOKEN="$(grep -oP 'name="_token" value="\K[^"]+' "$WORK/body" | head -1)"

echo "== Web search flow =="
if [[ -n "$NAME" && -n "$BIRTH" ]]; then
  check "POST /search two attrs" 200 "$(req -b "$J" -X POST "$BASE/search" --data-urlencode "_token=$TOKEN" --data-urlencode "full_name=$NAME" --data-urlencode "birth_date=$BIRTH")"
  contains "search result status" "Cocok penuh" "$WORK/body"
  contains "masked reference" "${PREF:0:8}" "$WORK/body"
  check "POST /search single attr (validation)" 302 "$(req -b "$J" -X POST "$BASE/search" --data-urlencode "_token=$TOKEN" --data-urlencode "full_name=$NAME")"
  check "GET /citizens/{ref}" 200 "$(req -b "$J" "$BASE/citizens/$PREF")"
else
  printf 'SKIP  search flow (dataset sintetis kosong)\n'
fi
check "GET /documents/{ref}" 200 "$(req -b "$J" "$BASE/documents/$DOC")"
check "GET /documents/{ref}/history" 200 "$(req -b "$J" "$BASE/documents/$DOC/history")"
check "GET /sources" 200 "$(req -b "$J" "$BASE/sources")"
check "GET /status" 200 "$(req -b "$J" "$BASE/status")"
check "GET /account" 200 "$(req -b "$J" "$BASE/account")"
check "GET /admin/users as operator (forbidden)" 403 "$(req -b "$J" "$BASE/admin/users")"

echo "== Web login (admin) =="
A="$WORK/admin.jar"
check "POST /login admin" 302 "$(login_web "$A" "$ADMIN_EMAIL" "$DEMO_PASSWORD")"
check "GET /admin/users" 200 "$(req -b "$A" "$BASE/admin/users")"
check "GET /admin/audit-logs" 200 "$(req -b "$A" "$BASE/admin/audit-logs")"
check "GET /admin/ontology" 200 "$(req -b "$A" "$BASE/admin/ontology")"

echo "== Web login (researcher) =="
R="$WORK/res.jar"
check "POST /login researcher" 302 "$(login_web "$R" "$RESEARCHER_EMAIL" "$DEMO_PASSWORD")"
check "GET /search as researcher" 403 "$(req -b "$R" "$BASE/search")"
check "GET /documents as researcher" 403 "$(req -b "$R" "$BASE/documents/$DOC")"

echo "== API auth & search =="
API="$WORK/api.json"
code="$(curl -sS -o "$API" -w '%{http_code}' -X POST "$BASE/api/v1/auth/login" -H 'Accept: application/json' -d "email=$OPERATOR_EMAIL" -d "password=$DEMO_PASSWORD" -d device_name=blackbox)"
check "POST /api/v1/auth/login" 200 "$code"
ATOKEN="$(php -r '$d=json_decode(file_get_contents($argv[1]),true); echo $d["data"]["token"]??"";' "$API")"
[[ -n "$ATOKEN" ]] && ok "token issued" || ko "token issued" "non-empty" "empty"
H=(-H "Authorization: Bearer $ATOKEN" -H 'Accept: application/json')
if [[ -n "$NAME" && -n "$BIRTH" ]]; then
  check "POST /api/v1/search/citizens" 200 "$(req "${H[@]}" -X POST "$BASE/api/v1/search/citizens" -d "full_name=$NAME" -d "birth_date=$BIRTH")"
  contains "api match_status" "exact_match" "$WORK/body"
  check "API search single attr (422)" 422 "$(req "${H[@]}" -X POST "$BASE/api/v1/search/citizens" -d "full_name=$NAME")"
  check "API search unauthenticated (401)" 401 "$(req -X POST "$BASE/api/v1/search/citizens" -H 'Accept: application/json' -d "full_name=$NAME" -d "birth_date=$BIRTH")"
fi
check "GET /api/v1/documents/{ref}" 200 "$(req "${H[@]}" "$BASE/api/v1/documents/$DOC")"
check "GET /api/v1/documents/{id}" 200 "$(req "${H[@]}" "$BASE/api/v1/documents/$DOCID")"
check "GET /api/v1/documents/{ref}/history" 200 "$(req "${H[@]}" "$BASE/api/v1/documents/$DOC/history")"
check "API unknown document (404)" 404 "$(req "${H[@]}" "$BASE/api/v1/documents/not-a-reference")"
check "API admin/users as operator (403)" 403 "$(req "${H[@]}" "$BASE/api/v1/admin/users")"
check "API search invalid token (401)" 401 "$(req -H 'Authorization: Bearer invalid-token' -H 'Accept: application/json' -X POST "$BASE/api/v1/search/citizens" -d "full_name=$NAME" -d "birth_date=$BIRTH")"

echo "== API admin =="
code="$(curl -sS -o "$WORK/admin.json" -w '%{http_code}' -X POST "$BASE/api/v1/auth/login" -H 'Accept: application/json' -d "email=$ADMIN_EMAIL" -d "password=$DEMO_PASSWORD" -d device_name=blackbox-admin)"
check "POST admin login" 200 "$code"
ADMTOKEN="$(php -r '$d=json_decode(file_get_contents($argv[1]),true); echo $d["data"]["token"]??"";' "$WORK/admin.json")"
check "GET /api/v1/admin/users as admin" 200 "$(req -H "Authorization: Bearer $ADMTOKEN" -H 'Accept: application/json' "$BASE/api/v1/admin/users")"

echo "== API logout revokes token =="
check "POST /api/v1/auth/logout" 200 "$(req "${H[@]}" -X POST "$BASE/api/v1/auth/logout")"
check "GET /api/v1/auth/me after logout (401)" 401 "$(req "${H[@]}" "$BASE/api/v1/auth/me")"

echo "-----------------------------------------"
echo "RESULT: PASS=$PASS FAIL=$FAIL"
[[ "$FAIL" -eq 0 ]]
