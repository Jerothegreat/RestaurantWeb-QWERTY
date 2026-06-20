<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/groq.php';
require_once dirname(__DIR__) . '/includes/validator.php';

session_start();
header('Content-Type: application/json');

$body = json_decode(file_get_contents('php://input'), true);
$text = trim($body['text'] ?? '');

if (strlen($text) > 300) {
    echo json_encode(['error' => 'Input too long']);
    exit;
}

$validation = validate_input($text, 'booking');
if (!$validation['safe']) {
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

$today = date('Y-m-d');

$messages = [
    [
        'role'    => 'system',
        'content' => "You are a reservation parser for a Japanese restaurant. Today is {$today}. Extract booking info from user text. Return ONLY valid JSON with only the fields you are confident about: {\"date\": \"YYYY-MM-DD\", \"time\": \"HH:MM\", \"guests\": int, \"message\": string}. Omit fields you cannot determine. Time must be in 24h format. Date must be absolute (resolve 'Friday', 'tomorrow', etc.).",
    ],
    [
        'role'    => 'user',
        'content' => $text,
    ],
];

$raw = groq_chat($messages, 'llama-3.1-8b-instant', 120);

if ($raw === '') {
    echo json_encode(['error' => 'Could not parse booking details']);
    exit;
}

// Strip markdown fences if present
$raw = preg_replace('/^```(?:json)?\s*/i', '', trim($raw));
$raw = preg_replace('/\s*```$/', '', $raw);

$parsed = json_decode(trim($raw), true);
if (!is_array($parsed)) {
    echo json_encode(['error' => 'Could not parse booking details']);
    exit;
}

$allowed = ['date', 'time', 'guests', 'message'];
$result  = array_intersect_key($parsed, array_flip($allowed));

echo json_encode($result);
