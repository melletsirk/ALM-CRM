#!/usr/bin/env bash
# ================================================================
# ALM Logistic CRM — Pruebas de Integración E2E v2
# ================================================================

BASE="http://localhost:8000/api"
TMP="/tmp/alm_test_$$"
PASS=0; FAIL=0; declare -a ERRORS

green() { echo -e "  \033[32m✔\033[0m  $*"; }
red()   { echo -e "  \033[31m✘\033[0m  $*"; ERRORS+=("$*"); ((FAIL++)); return 1; }
bold()  { echo -e "\n\033[1m$*\033[0m"; }

# Ejecuta curl, guarda en $TMP.json, extrae campo con jq-lite (python3)
call() { curl -s "${@}" > "$TMP.json"; }
jq()  { python3 -c "import sys,json; d=json.load(open('$TMP.json')); print($1)" 2>/dev/null || echo "__err__"; }

assert_eq() {
  local desc="$1" actual="$2" expected="$3"
  if [[ "$actual" == "$expected" ]]; then
    green "$desc"; ((PASS++))
  else
    red "$desc → esperado='$expected' real='$actual'"
  fi
}

assert_ok() {
  local desc="$1" val="$2"
  if [[ -n "$val" && "$val" != "null" && "$val" != "__err__" && "$val" != "None" && "$val" != "0" ]]; then
    green "$desc (→ ${val:0:50})"; ((PASS++))
  else
    red "$desc → valor vacío/null (→ '$val')"
  fi
}

cleanup() { rm -f "$TMP.json" "$TMP"_*.json; }
trap cleanup EXIT

# ── PRUEBA 0: Salud ──────────────────────────────────────────────
bold "══ PRUEBA 0: Salud del sistema"
call "$BASE/ping"
assert_eq "GET /api/ping → status=ok" "$(jq "d['status']")" "ok"

# ── PRUEBA 1: Autenticación ──────────────────────────────────────
bold "══ PRUEBA 1: Autenticación"

call -X POST "$BASE/login" \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"email":"gerente@almlogistic.pe","password":"password"}'
TOKEN=$(jq "d['token']")
ROLE=$(jq "d['user']['role']")
assert_ok "POST /login → token"           "$TOKEN"
assert_eq "Rol del gerente"               "$ROLE" "gerente"

AUTH=(-H "Authorization: Bearer $TOKEN" -H "Accept: application/json")

call -X POST "$BASE/login" \
  -H "Content-Type: application/json" -H "Accept: application/json" \
  -d '{"email":"gerente@almlogistic.pe","password":"WRONG"}'
assert_eq "Login incorrecto → 401 message" "$(jq "d.get('message','')")" "Credenciales incorrectas."

call "$BASE/me" "${AUTH[@]}"
assert_eq "GET /me → email correcto" "$(jq "d['email']")" "gerente@almlogistic.pe"

# ── PRUEBA 2: Dashboard ──────────────────────────────────────────
bold "══ PRUEBA 2: Dashboard"

call "$BASE/dashboard" "${AUTH[@]}"
assert_ok "leads.total"             "$(jq "d['leads']['total']")"
assert_ok "clients.total"           "$(jq "d['clients']['total']")"
assert_ok "quotations.total"        "$(jq "d['quotations']['total']")"
assert_ok "invoices.total_amount"   "$(jq "d['invoices']['total_amount']")"
OP_COUNT_BEFORE=$(jq "d['operations']['total']")

# ── PRUEBA 3: Leads + Automatismo Lead→Cliente ───────────────────
bold "══ PRUEBA 3: Leads + automatismo Lead→Cliente"

call "$BASE/leads" "${AUTH[@]}"
assert_ok "GET /leads → lista" "$(jq "str(len(d['data']))")"

# Crear
call -X POST "$BASE/leads" "${AUTH[@]}" \
  -H "Content-Type: application/json" \
  -d '{"company_name":"Test Integration SA","contact_name":"Robot Prueba","email":"robot@test.pe","phone":"01-9999999","status":"nuevo","notes":"Lead de prueba"}'
LEAD_ID=$(jq "d['data']['id']")
assert_ok "POST /leads → id asignado"   "$LEAD_ID"
assert_eq "Nuevo lead → status=nuevo"   "$(jq "d['data']['status']")" "nuevo"

# Actualizar a cotizar
call -X PUT "$BASE/leads/$LEAD_ID" "${AUTH[@]}" \
  -H "Content-Type: application/json" -d '{"status":"cotizar"}'
assert_eq "PUT /leads → status=cotizar" "$(jq "d['data']['status']")" "cotizar"

# AUTOMATISMO: ganado → crea cliente
call -X PUT "$BASE/leads/$LEAD_ID" "${AUTH[@]}" \
  -H "Content-Type: application/json" -d '{"status":"ganado"}'
assert_eq   "PUT /leads → status=ganado"               "$(jq "d['data']['status']")"    "ganado"
CLIENT_FROM_LEAD=$(jq "d['data']['client_id']")
assert_ok   "AUTOMATISMO → client_id asignado al lead" "$CLIENT_FROM_LEAD"

call "$BASE/clients/$CLIENT_FROM_LEAD" "${AUTH[@]}"
assert_eq "Cliente auto-creado → company_name" "$(jq "d['data']['company_name']")" "Test Integration SA"

# ── PRUEBA 4: Clientes + Ficha 360 ──────────────────────────────
bold "══ PRUEBA 4: Clientes + Ficha 360"

call "$BASE/clients" "${AUTH[@]}"
TOTAL_CLIENTS=$(jq "len(d['data'])")
assert_ok "GET /clients → lista" "$TOTAL_CLIENTS"

# Update cliente
call -X PUT "$BASE/clients/$CLIENT_FROM_LEAD" "${AUTH[@]}" \
  -H "Content-Type: application/json" -d '{"address":"Av. Prueba 123, Lima"}'
assert_eq "PUT /clients → address actualizada" "$(jq "d['data']['address']")" "Av. Prueba 123, Lima"

# Ficha 360 del primer cliente con operaciones (id=1)
call "$BASE/clients/1" "${AUTH[@]}"
assert_ok  "GET /clients/1 → company_name"    "$(jq "d['data']['company_name']")"
assert_eq  "Ficha 360 → quotations es array"  "$(jq "type(d['data']['quotations']).__name__")"  "list"
assert_eq  "Ficha 360 → operations es array"  "$(jq "type(d['data']['operations']).__name__")"  "list"

# Validación RUC duplicado
call -X POST "$BASE/clients" "${AUTH[@]}" \
  -H "Content-Type: application/json" \
  -d '{"company_name":"Dup Test","ruc":"20601234567"}'
assert_ok "POST /clients RUC duplicado → error" "$(jq "str(d.get('errors',{}).get('ruc','error'))")"

# ── PRUEBA 5: Cotizaciones + margen + aprobación automática ──────
bold "══ PRUEBA 5: Cotizaciones + automatismo Cotización→Operación"

# Crear
call -X POST "$BASE/quotations" "${AUTH[@]}" \
  -H "Content-Type: application/json" \
  -d "{\"client_id\":$CLIENT_FROM_LEAD,\"incoterm\":\"CIF\",\"port_origin\":\"Shanghai, China\",\"port_destination\":\"Callao, Peru\",\"cargo_type\":\"LCL\",\"weight\":1500,\"volume\":8.5,\"price_supplier\":1200,\"price_client\":1600,\"notes\":\"Prueba integración\"}"
Q_ID=$(jq "d['data']['id']")
MARGIN=$(jq "int(d['data']['margin'])")
assert_ok  "POST /quotations → id"          "$Q_ID"
assert_eq  "Cotización → status=nueva"      "$(jq "d['data']['status']")" "nueva"
assert_eq  "Margen calculado = 400"         "$MARGIN" "400"

# Validación campo inválido
call -X POST "$BASE/quotations" "${AUTH[@]}" \
  -H "Content-Type: application/json" \
  -d "{\"client_id\":$CLIENT_FROM_LEAD,\"incoterm\":\"FOB\",\"port_origin\":\"X\",\"port_destination\":\"Y\",\"cargo_type\":\"FCL\",\"weight\":-1,\"volume\":5,\"price_supplier\":100,\"price_client\":200}"
assert_ok "Validación peso negativo → errors.weight" "$(jq "str(d.get('errors',{}).get('weight','err'))")"

# AUTOMATISMO: Aprobar → debe crear operación
call -X PATCH "$BASE/quotations/$Q_ID" "${AUTH[@]}" \
  -H "Content-Type: application/json" -d '{"status":"aprobada"}'
assert_eq "PATCH /quotations → status=aprobada" "$(jq "d['data']['status']")" "aprobada"
NEW_OP_ID=$(jq "d['data']['operation']['id']")
assert_ok "AUTOMATISMO → operación creada con id" "$NEW_OP_ID"

call "$BASE/dashboard" "${AUTH[@]}"
OP_COUNT_AFTER=$(jq "d['operations']['total']")
assert_eq "AUTOMATISMO → operations.total+1" "$OP_COUNT_AFTER" "$((OP_COUNT_BEFORE + 1))"

# ── PRUEBA 6: Operaciones + Timeline ─────────────────────────────
bold "══ PRUEBA 6: Operaciones + Timeline automático"

call "$BASE/operations/$NEW_OP_ID" "${AUTH[@]}"
assert_eq "GET /operations/:id → status=preparacion" "$(jq "d['data']['status']")"         "preparacion"
assert_eq "Timeline → es array"                      "$(jq "type(d['data']['timeline_events']).__name__")" "list"
TL_INIT=$(jq "len(d['data']['timeline_events'])")
assert_ok "Timeline inicial → al menos 1 evento"    "$TL_INIT"

# Cambio de estado → agrega evento timeline
call -X PUT "$BASE/operations/$NEW_OP_ID" "${AUTH[@]}" \
  -H "Content-Type: application/json" \
  -d '{"status":"en_transito","shipping_company":"MSC Mediterranean","bl_number":"MSCU9876543210"}'
assert_eq "PUT /operations → status=en_transito"  "$(jq "d['data']['status']")"          "en_transito"
assert_eq "PUT /operations → shipping_company"     "$(jq "d['data']['shipping_company']")" "MSC Mediterranean"
TL_AFTER=$(jq "len(d['data']['timeline_events'])")
assert_ok "Timeline creció tras cambio de estado"  "$([ "$TL_AFTER" -gt "$TL_INIT" ] && echo 'ok')"

# ── PRUEBA 7: Facturación ────────────────────────────────────────
bold "══ PRUEBA 7: Facturación"

call "$BASE/invoices" "${AUTH[@]}"
# Buscar la factura de la operación recién creada
INV_ID=$(python3 -c "
import json
data = json.load(open('$TMP.json'))
inv = next((str(i['id']) for i in data['data'] if i.get('operation',{}).get('id')==$NEW_OP_ID), None)
print(inv or '')
" 2>/dev/null)
assert_ok "GET /invoices → factura de operación de prueba" "$INV_ID"

if [[ -n "$INV_ID" ]]; then
  call -X PATCH "$BASE/invoices/$INV_ID" "${AUTH[@]}" \
    -H "Content-Type: application/json" \
    -d '{"invoice_number":"F001-00009999","status":"facturado","issued_at":"2026-07-12"}'
  assert_eq "PATCH /invoices → invoice_number" "$(jq "d['data']['invoice_number']")" "F001-00009999"
  assert_eq "PATCH /invoices → status=facturado" "$(jq "d['data']['status']")"      "facturado"
fi

# ── PRUEBA 8: Limpieza + Logout ──────────────────────────────────
bold "══ PRUEBA 8: Limpieza + Logout con revocación de token"

call -X DELETE "$BASE/leads/$LEAD_ID" "${AUTH[@]}"
assert_eq "DELETE /leads/:id → eliminado" "$(jq "d['message']")" "Lead eliminado correctamente."

call -X POST "$BASE/logout" "${AUTH[@]}"
assert_eq "POST /logout → sesión cerrada" "$(jq "d['message']")" "Sesión cerrada correctamente."

HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$BASE/me" "${AUTH[@]}")
assert_eq "GET /me con token revocado → 401" "$HTTP_CODE" "401"

# ── Resultado ────────────────────────────────────────────────────
TOTAL=$((PASS + FAIL))
echo ""
bold "══════════════════════════════════════════"
if [[ $FAIL -eq 0 ]]; then
  echo -e "\n  \033[1;32m✔  TODAS LAS PRUEBAS PASARON: $PASS/$TOTAL\033[0m\n"
else
  echo -e "\n  \033[1;31m✘  FALLOS: $FAIL/$TOTAL  ·  PASADAS: $PASS/$TOTAL\033[0m"
  echo -e "\n  Errores detectados:"
  for e in "${ERRORS[@]}"; do echo -e "    \033[31m→\033[0m $e"; done
  echo ""
fi
bold "══════════════════════════════════════════"
