<?php
// Router del server di prova per i test che chiamano gli endpoint HTTP
// (TokenRequest, IntrospectionRequest, RevocationRequest). Avviato dallo
// script scripts/run-tests.sh con `php -S 127.0.0.1:8900 tests/fake_op_router.php`:
// le richieste dei test richiedono solo una risposta HTTP 200 (i hook sono null),
// quindi il router risponde con un corpo OAuth mínimo per qualunque percorso.
$percorso = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

http_response_code(200);
header('Content-Type: application/json');

if ($metodo === 'POST' && str_contains((string) $percorso, 'introspect')) {
    echo json_encode(['active' => true, 'scope' => 'openid', 'sub' => 'TEST']);
    return;
}
if ($metodo === 'POST' && str_contains((string) $percorso, 'revoke')) {
    echo json_encode(['status' => 'ok']);
    return;
}
if ($metodo === 'POST') {
    // token endpoint (e qualunque altro POST): risposta OAuth minima
    echo json_encode([
        'access_token' => 'TEST-ACCESS-TOKEN',
        'id_token' => 'TEST-ID-TOKEN',
        'token_type' => 'Bearer',
        'expires_in' => 600,
    ]);
    return;
}
echo json_encode(['status' => 'ok']);
