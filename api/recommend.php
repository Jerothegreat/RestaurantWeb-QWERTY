<?php
session_start();
header('Content-Type: application/json');

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/groq.php';

function json_error(string $msg): void {
    echo json_encode(['error' => $msg]);
    exit;
}

// Parse body
$body = json_decode(file_get_contents('php://input'), true);
$product_id = isset($body['product_id']) ? (int) $body['product_id'] : 0;

if ($product_id <= 0) {
    json_error('Invalid product_id');
}

// Session cache
if (isset($_SESSION['rec_cache'][$product_id])) {
    echo json_encode($_SESSION['rec_cache'][$product_id]);
    exit;
}

try {
    $db = db_connect();

    // Fetch selected product
    $stmt = $db->prepare('SELECT name, category, price FROM products WHERE id = ?');
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        json_error('Product not found');
    }

    // Fetch all other available products
    $stmt = $db->prepare("SELECT id, name, category FROM products WHERE id != ? AND availability != 'Unavailable'");
    $stmt->execute([$product_id]);
    $others = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Format compact list
    $list = implode(', ', array_map(
        fn($p) => "id:{$p['id']}|{$p['name']}|{$p['category']}",
        $others
    ));

    $messages = [
        [
            'role'    => 'system',
            'content' => 'You are a menu pairing expert for a Japanese restaurant. Given the selected dish, recommend exactly 2-3 items from the list that pair well with it. Return ONLY valid JSON array: [{"id": int, "name": string, "reason": string}]. Keep each reason under 10 words.',
        ],
        [
            'role'    => 'user',
            'content' => "Selected: {$product['name']} ({$product['category']})\nAvailable items: {$list}",
        ],
    ];

    $raw = groq_chat($messages, 'llama-3.3-70b-versatile', 200);
    if ($raw === '') {
        json_error('AI service unavailable');
    }

    // Strip markdown fences if present
    $raw = preg_replace('/^```(?:json)?\s*/i', '', trim($raw));
    $raw = preg_replace('/\s*```$/', '', $raw);

    $recs = json_decode(trim($raw), true);
    if (!is_array($recs)) {
        json_error('Failed to parse recommendations');
    }

    $_SESSION['rec_cache'][$product_id] = $recs;
    echo json_encode($recs);

} catch (Exception $e) {
    json_error('Server error');
}
