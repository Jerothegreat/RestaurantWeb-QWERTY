<?php
session_start();

require_once dirname(__DIR__) . '/includes/validator.php';
require_once dirname(__DIR__) . '/includes/groq.php';
require_once dirname(__DIR__) . '/includes/menu_context.php';
require_once dirname(__DIR__) . '/config.php';

header('Content-Type: application/json');

// Parse JSON body
$body     = json_decode(file_get_contents('php://input'), true);
$messages = $body['messages'] ?? [];

// Extract last user message
$last_user_message = '';
foreach (array_reverse($messages) as $msg) {
    if (($msg['role'] ?? '') === 'user') {
        $last_user_message = trim($msg['content'] ?? '');
        break;
    }
}

if ($last_user_message === '') {
    echo json_encode(['error' => 'No message provided.']);
    exit;
}

// Rate limit check (must come before validate_input to save Groq calls)
if (!check_session_rate_limit(20)) {
    echo json_encode(['error' => 'Too many requests. Please try again later.']);
    exit;
}

// Safety validation
$validation = validate_input($last_user_message);
if (!$validation['safe']) {
    echo json_encode(['error' => 'I can only help with restaurant-related questions.']);
    exit;
}

// Build system prompt
$system_prompt = sprintf(
    "You are a helpful assistant for %s, a Japanese restaurant.\n" .
    "Address: %s\nPhone: %s\nHours: %s\n\n%s\n\n" .
    "Answer questions about the menu, reservations, and restaurant info. Be concise and friendly.",
    RESTAURANT_NAME,
    RESTAURANT_ADDRESS,
    RESTAURANT_PHONE,
    RESTAURANT_HOURS,
    get_menu_context()
);

// Cap history to last 6 messages
$history = array_slice($messages, -6);

$messages_with_system = array_merge(
    [['role' => 'system', 'content' => $system_prompt]],
    $history
);

$reply = groq_chat($messages_with_system, 'llama-3.3-70b-versatile', 400);

if ($reply === '') {
    echo json_encode(['error' => 'Sorry, I could not get a response. Please try again.']);
    exit;
}

echo json_encode([
    'reply'  => $reply,
    'intent' => $validation['intent'],
]);
