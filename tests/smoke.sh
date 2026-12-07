#!/usr/bin/env bash
# =====================================================================
# Teste de fumaça: percorre os fluxos principais e confere os status HTTP.
#
# Uso:   bash tests/smoke.sh [URL_BASE]
# Ex.:   bash tests/smoke.sh http://localhost:8080
#        bash tests/smoke.sh https://estoquefacil-two.vercel.app
#
# Cria um usuário de teste com e-mail único; categorias e produtos
# criados são excluídos ao final.
# =====================================================================
set -u

BASE="${1:-http://localhost:8080}"
BASE="${BASE%/}"
TMP="$(mktemp -d)"
JAR="$TMP/cookies.txt"
API_JAR="$TMP/api-cookies.txt"
EMAIL="smoke$(date +%s)$RANDOM@teste.com"
SENHA="senhaSegura123"
JSON="Content-Type: application/json"
FALHAS=0

trap 'rm -rf "$TMP"' EXIT

verificar() { # verificar <esperado> <obtido> <descrição>
    if [ "$1" = "$2" ]; then
        printf '  OK    %-55s %s\n' "$3" "$2"
    else
        printf '  FALHA %-55s esperado %s, veio %s\n' "$3" "$1" "$2"
        FALHAS=$((FALHAS + 1))
    fi
}

status() { # status <arquivo-cookies> <curl args...>
    local jar="$1"; shift
    curl -s -o "$TMP/corpo" -w '%{http_code}' -b "$jar" -c "$jar" "$@"
}

token() { # token CSRF da página informada
    curl -s -b "$JAR" -c "$JAR" "$BASE$1" | grep -o 'name="_csrf" value="[^"]*"' | head -1 | sed 's/.*value="//;s/"$//'
}

echo "Testando $BASE"

echo "Sistema"
verificar 200 "$(status "$JAR" "$BASE/health")" "GET /health (aplicação + banco)"
verificar 404 "$(status "$JAR" "$BASE/pagina-inexistente")" "GET rota inexistente"

echo "Autenticação (telas)"
verificar 302 "$(status "$JAR" "$BASE/")" "GET / sem login redireciona"
verificar 200 "$(status "$JAR" "$BASE/cadastro")" "GET /cadastro"
verificar 403 "$(status "$JAR" -d "nome=X" "$BASE/cadastro")" "POST /cadastro sem token CSRF"
T="$(token /cadastro)"
verificar 422 "$(status "$JAR" --data-urlencode "_csrf=$T" -d "nome=&email=x&senha=1&senha_confirmacao=2" "$BASE/cadastro")" "POST /cadastro inválido"
verificar 302 "$(status "$JAR" --data-urlencode "_csrf=$T" -d "nome=Teste Smoke&email=$EMAIL&senha=$SENHA&senha_confirmacao=$SENHA" "$BASE/cadastro")" "POST /cadastro válido"
verificar 200 "$(status "$JAR" "$BASE/")" "GET / logado"
T="$(token /)"
verificar 302 "$(status "$JAR" --data-urlencode "_csrf=$T" "$BASE/logout")" "POST /logout"
verificar 302 "$(status "$JAR" "$BASE/produtos")" "GET /produtos após logout redireciona"
T="$(token /login)"
verificar 401 "$(status "$JAR" --data-urlencode "_csrf=$T" -d "email=$EMAIL&senha=errada123" "$BASE/login")" "POST /login com senha errada"
verificar 302 "$(status "$JAR" --data-urlencode "_csrf=$T" -d "email=$EMAIL&senha=$SENHA" "$BASE/login")" "POST /login válido"

echo "CRUD de categorias (telas)"
T="$(token /categorias)"
verificar 302 "$(status "$JAR" --data-urlencode "_csrf=$T" -d "nome=Categoria Smoke&descricao=Teste" "$BASE/categorias")" "POST /categorias"
verificar 422 "$(status "$JAR" --data-urlencode "_csrf=$T" -d "nome=categoria smoke" "$BASE/categorias")" "POST /categorias com nome repetido"
verificar 200 "$(status "$JAR" "$BASE/categorias")" "GET /categorias"
CAT_ID="$(grep -o 'categorias/[0-9]*/editar' "$TMP/corpo" | head -1 | grep -o '[0-9]*')"
verificar 200 "$(status "$JAR" "$BASE/categorias/$CAT_ID/editar")" "GET /categorias/{id}/editar"
verificar 302 "$(status "$JAR" --data-urlencode "_csrf=$T" -d "_method=PUT&nome=Categoria Smoke 2&descricao=" "$BASE/categorias/$CAT_ID")" "PUT /categorias/{id}"

echo "CRUD de produtos (telas)"
verificar 302 "$(status "$JAR" --data-urlencode "_csrf=$T" -d "nome=Produto Smoke&categoria_id=$CAT_ID&preco=24,90&quantidade=10" "$BASE/produtos")" "POST /produtos"
verificar 422 "$(status "$JAR" --data-urlencode "_csrf=$T" -d "nome=&categoria_id=$CAT_ID&preco=-1&quantidade=1.5" "$BASE/produtos")" "POST /produtos inválido"
verificar 200 "$(status "$JAR" "$BASE/produtos?busca=smoke")" "GET /produtos?busca="
PROD_ID="$(grep -o 'produtos/[0-9]*/editar' "$TMP/corpo" | head -1 | grep -o '[0-9]*')"
verificar 200 "$(status "$JAR" "$BASE/produtos/$PROD_ID/editar")" "GET /produtos/{id}/editar"
verificar 302 "$(status "$JAR" --data-urlencode "_csrf=$T" -d "_method=PUT&nome=Produto Smoke 2&categoria_id=$CAT_ID&preco=19.90&quantidade=0" "$BASE/produtos/$PROD_ID")" "PUT /produtos/{id}"
status "$JAR" --data-urlencode "_csrf=$T" -d "_method=DELETE" "$BASE/categorias/$CAT_ID" >/dev/null
verificar 200 "$(status "$JAR" "$BASE/categorias/$CAT_ID/editar")" "DELETE categoria com produto é recusado"
verificar 302 "$(status "$JAR" --data-urlencode "_csrf=$T" -d "_method=DELETE" "$BASE/produtos/$PROD_ID")" "DELETE /produtos/{id}"
verificar 404 "$(status "$JAR" "$BASE/produtos/$PROD_ID/editar")" "GET produto excluído"

echo "API REST"
verificar 401 "$(status "$API_JAR" "$BASE/api/produtos")" "GET /api/produtos sem login"
verificar 415 "$(status "$API_JAR" -X POST -d "email=x" "$BASE/api/login")" "POST /api/login sem JSON"
verificar 200 "$(status "$API_JAR" -X POST -H "$JSON" -d "{\"email\":\"$EMAIL\",\"senha\":\"$SENHA\"}" "$BASE/api/login")" "POST /api/login"
verificar 200 "$(status "$API_JAR" "$BASE/api/categorias")" "GET /api/categorias"
verificar 201 "$(status "$API_JAR" -X POST -H "$JSON" -d "{\"nome\":\"Produto API\",\"categoria_id\":$CAT_ID,\"preco\":9.99,\"quantidade\":5}" "$BASE/api/produtos")" "POST /api/produtos"
API_ID="$(grep -o '"id":[0-9]*' "$TMP/corpo" | head -1 | cut -d: -f2)"
verificar 422 "$(status "$API_JAR" -X POST -H "$JSON" -d '{"nome":""}' "$BASE/api/produtos")" "POST /api/produtos inválido"
verificar 200 "$(status "$API_JAR" "$BASE/api/produtos/$API_ID")" "GET /api/produtos/{id}"
verificar 200 "$(status "$API_JAR" -X PUT -H "$JSON" -d "{\"nome\":\"Produto API 2\",\"categoria_id\":$CAT_ID,\"preco\":\"12,50\",\"quantidade\":7}" "$BASE/api/produtos/$API_ID")" "PUT /api/produtos/{id}"
verificar 409 "$(status "$API_JAR" -X DELETE "$BASE/api/categorias/$CAT_ID")" "DELETE /api/categorias/{id} com produto"
verificar 204 "$(status "$API_JAR" -X DELETE "$BASE/api/produtos/$API_ID")" "DELETE /api/produtos/{id}"
verificar 204 "$(status "$API_JAR" -X DELETE "$BASE/api/categorias/$CAT_ID")" "DELETE /api/categorias/{id}"
verificar 404 "$(status "$API_JAR" "$BASE/api/categorias/$CAT_ID")" "GET categoria excluída"
verificar 204 "$(status "$API_JAR" -X POST "$BASE/api/logout")" "POST /api/logout"

echo
if [ "$FALHAS" -eq 0 ]; then
    echo "Todos os testes passaram."
else
    echo "$FALHAS teste(s) falharam."
    exit 1
fi
