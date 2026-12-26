#!/usr/bin/env bash
# Porting PHP 8.3: avvia il server di prova (finto provider OIDC) e esegue phpunit.
# Uso: scripts/run-tests.sh   (da dentro la cartella della libreria)
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PORTA="${SPID_CIE_OIDC_TEST_PORT:-8900}"

XDEBUG_MODE=off php -S "127.0.0.1:${PORTA}" "$ROOT/tests/fake_op_router.php" >/dev/null 2>&1 &
SERVER_PID=$!
trap 'kill "$SERVER_PID" 2>/dev/null || true' EXIT

# attende che il server di prova risponda
for _ in $(seq 1 50); do
    if curl -s -o /dev/null "http://127.0.0.1:${PORTA}/"; then
        break
    fi
    sleep 0.1
done

export SPID_CIE_OIDC_TEST_BASEURL="http://127.0.0.1:${PORTA}"
cd "$ROOT"
XDEBUG_MODE=off vendor/bin/phpunit "$@"
