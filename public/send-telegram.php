<?php

$configPath = __DIR__ . '/config.ini';
$config = parse_ini_file($configPath);

header('Content-Type: application/json');

if ($config === false) {
    http_response_code(500);
    echo json_encode(['error' => 'không đọc được config']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'chỉ support POST method']);
    exit;
}

$rawInput = file_get_contents('php://input');
$payload = json_decode($rawInput, true);

if (!is_array($payload)) {
    http_response_code(400);
    echo json_encode(['error' => 'payload không hợp lệ']);
    exit;
}

$message = trim($payload['message'] ?? '');
$messageId = $payload['message_id'] ?? null;
$chatId = $payload['chatId'] ?? null;
$parseMode = $payload['parseMode'] ?? 'HTML';

if ($message === '') {
    http_response_code(400);
    echo json_encode(['error' => 'thiếu message']);
    exit;
}

$targetChatId = $config['chat_id'];

if ($chatId === 'noti') {
    $targetChatId = $config['noti_chat_id'];
} elseif (!empty($chatId)) {
    $targetChatId = $chatId;
}

$apiPayload = [
    'chat_id' => $targetChatId,
    'text' => $message,
    'parse_mode' => $parseMode
];

if ($messageId) {
    $apiPayload['reply_to_message_id'] = $messageId;
}

$telegramResponse = callTelegramApi('sendMessage', $apiPayload, $config['token']);

if (!$telegramResponse['ok']) {
    http_response_code(500);
    echo json_encode(['error' => 'lỗi gửi telegram', 'details' => $telegramResponse['description'] ?? 'unknown']);
    exit;
}

echo json_encode([
    'success' => true,
    'message_id' => $telegramResponse['result']['message_id'] ?? null,
]);

function callTelegramApi(string $method, array $payload, string $token): array
{
    $url = sprintf('https://api.telegram.org/bot%s/%s', $token, $method);

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false) {
        return [
            'ok' => false,
            'description' => $error ?: 'curl error',
            'status' => $status,
        ];
    }

    $decoded = json_decode($response, true);

    if (!is_array($decoded)) {
        return [
            'ok' => false,
            'description' => 'invalid json response',
            'status' => $status,
        ];
    }

    return $decoded;
}

