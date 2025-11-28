<?php
// Siempre respondemos en JSON
header('Content-Type: application/json');

// Leemos las cabeceras para sacar Authorization
$headers = getallheaders();

if (!isset($headers['Authorization'])) {
    http_response_code(403);
    echo json_encode(['message' => 'No se ha enviado token.']);
    exit;
}

// La cabecera viene tipo: "Bearer token_aquí"
list($tipo, $token) = explode(' ', $headers['Authorization'], 2);

// Comprobamos formato básico
if (trim($tipo) !== 'Bearer' || empty($token)) {
    http_response_code(403);
    echo json_encode(['message' => 'Formato de token no válido.']);
    exit;
}

// Intentamos decodificar el token (base64 con JSON dentro)
$payloadJson = base64_decode($token);
$payload = json_decode($payloadJson, true);

if (!$payload || !isset($payload['username'])) {
    http_response_code(403);
    echo json_encode(['message' => 'Token inválido o dañado.']);
    exit;
}

// En este punto consideramos el token correcto
$username = $payload['username'];
$fecha = date('d/m/Y');
$hora  = date('H:i');

// Devolvemos los datos al cliente
echo json_encode([
    'username' => $username,
    'fecha'    => $fecha,
    'hora'     => $hora
]);
