<?php
// Siempre devolvemos JSON
header('Content-Type: application/json');

// Leo el cuerpo de la petición (viene en JSON)
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Si no viene bien formado
if (!$data || !isset($data['username']) || !isset($data['password'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Petición incorrecta.']);
    exit;
}

$username = $data['username'];
$password = $data['password'];

// Lista simple de usuarios válidos (para la práctica)
$usuarios = [
    ['username' => 'admin', 'password' => '1234'],
    ['username' => 'user',  'password' => 'abcd']
];

$valido = false;

foreach ($usuarios as $usuario) {
    if ($usuario['username'] === $username && $usuario['password'] === $password) {
        $valido = true;
        break;
    }
}

// Si las credenciales no coinciden
if (!$valido) {
    http_response_code(401);
    echo json_encode(['message' => 'Usuario o contraseña incorrectos.']);
    exit;
}

// Si es correcto, genero un token sencillo (no es JWT real, pero vale para la práctica)
// El token es solo un JSON con usuario y fecha codificado en base64
$payload = [
    'username' => $username,
    'iat'      => time()
];

$token = base64_encode(json_encode($payload));

// Devuelvo token y nombre de usuario
echo json_encode([
    'token'    => $token,
    'username' => $username
]);
