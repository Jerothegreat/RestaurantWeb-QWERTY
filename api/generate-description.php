<?php
session_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/groq.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$body = json_decode(file_get_contents('php://input'), true);

$name          = substr(strip_tags($body['name']          ?? ''), 0, 80);
$japanese_name = substr(strip_tags($body['japanese_name'] ?? ''), 0, 80);
$category      = substr(strip_tags($body['category']      ?? ''), 0, 80);

if ($name === '') {
    echo json_encode(['error' => 'Product name required']);
    exit;
}

$messages = [
    [
        'role'    => 'system',
        'content' => 'You are a professional menu writer for a Japanese restaurant. Write appetizing, concise menu descriptions. Return ONLY the description text, no quotes, no labels, no extra formatting.',
    ],
    [
        'role'    => 'user',
        'content' => "Write a 2-sentence menu description for: {$name} ({$japanese_name}) — category: {$category}. Make it sound delicious and authentic.",
    ],
];

$result = groq_chat($messages, 'llama-3.3-70b-versatile', 150);

// Strip any leading/trailing quotes or label prefixes the model might add
$result = trim($result, " \t\n\r\0\x0B\"'");
$result = preg_replace('/^(Description|Menu description)\s*:\s*/i', '', $result);

echo json_encode(['description' => $result]);
