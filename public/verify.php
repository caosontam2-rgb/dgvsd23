<?php

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'chỉ support POST method']);
    exit;
}

$token = time();
setcookie('token', $token, [
    'expires' => time() + 300,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax'
]);

echo json_encode([
    'success' => true,
]);

