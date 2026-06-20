<?php
/**
 * Sakura Restaurant — A2A node.
 *
 * Exposes the restaurant as an A2A agent. An orchestrator (e.g. your portfolio
 * site) sends a natural-language message via JSON-RPC `message/send`; this node
 * uses Groq tool-calling to route the message to one of its skills, runs the
 * skill locally, and returns the answer as an A2A task artifact.
 *
 * Discovery: the agent card lives at /api/agent-card.php (and /.well-known/agent.json).
 */

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/groq.php';
require_once dirname(__DIR__) . '/includes/menu_context.php';
require_once dirname(__DIR__) . '/includes/a2a_server.php';

/* ---------------------------------------------------------------------------
 * Skills (project-specific). Each returns a plain string → becomes the artifact.
 * ------------------------------------------------------------------------- */

function skill_get_info(): string {
    return RESTAURANT_NAME . " — " . RESTAURANT_TAGLINE . "\n"
        . "Address: " . RESTAURANT_ADDRESS . "\n"
        . "Phone: "   . RESTAURANT_PHONE . "\n"
        . "Email: "   . RESTAURANT_EMAIL . "\n"
        . "Hours: "   . RESTAURANT_HOURS;
}

function skill_get_menu(string $category = ''): string {
    try {
        $db = db_connect();
        if ($category !== '') {
            $stmt = $db->prepare("SELECT name, namejap, category, price FROM products WHERE availability != 'Unavailable' AND category = ?");
            $stmt->execute([$category]);
        } else {
            $stmt = $db->query("SELECT name, namejap, category, price FROM products WHERE availability != 'Unavailable'");
        }
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return 'Menu currently unavailable.';
    }
    if (!$rows) {
        return $category !== '' ? "No items found in category: {$category}." : 'Menu currently unavailable.';
    }
    $lines = [];
    foreach ($rows as $r) {
        $jap = $r['namejap'] ? " ({$r['namejap']})" : '';
        $lines[] = "[{$r['category']}] {$r['name']}{$jap} - ₱" . number_format((float) $r['price'], 0);
    }
    return implode("\n", $lines);
}

function skill_check_availability(string $date): string {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return 'Please provide a date in YYYY-MM-DD format.';
    }
    try {
        $db = db_connect();
        $stmt = $db->prepare("SELECT reservation_time, SUM(number_of_guests) AS booked FROM reservation_tb WHERE reservation_date = ? GROUP BY reservation_time");
        $stmt->execute([$date]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        return 'Availability information is temporarily unavailable.';
    }
    if (!$rows) {
        return "All time slots are open for {$date} (up to 10 guests per slot).";
    }
    $lines = ["Availability for {$date} (max 10 guests per slot):"];
    foreach ($rows as $r) {
        $remaining = max(0, 10 - (int) $r['booked']);
        $lines[] = "{$r['reservation_time']}: {$remaining} seats remaining";
    }
    return implode("\n", $lines);
}

function skill_get_recommendation(string $item): string {
    $messages = [
        ['role' => 'system', 'content' => 'You are a Japanese restaurant pairing expert. Given a guest interest and the menu, suggest 2-3 complementary items in two concise sentences.'],
        ['role' => 'user', 'content' => "Menu:\n" . get_menu_context() . "\n\nGuest is interested in: {$item}. What pairs well?"],
    ];
    $reply = groq_chat($messages, 'llama-3.3-70b-versatile', 200);
    return $reply !== '' ? $reply : 'Recommendations are temporarily unavailable.';
}

/* ---------------------------------------------------------------------------
 * Tool definitions advertised to the routing model.
 * ------------------------------------------------------------------------- */

function a2a_tools(): array {
    return [
        ['type' => 'function', 'function' => [
            'name' => 'get_info',
            'description' => 'Get restaurant name, address, phone, email, and opening hours.',
            'parameters' => ['type' => 'object', 'properties' => new stdClass()],
        ]],
        ['type' => 'function', 'function' => [
            'name' => 'get_menu',
            'description' => 'Get the current menu, optionally filtered by category (Lunch, Dinner, Appetizer, Drink).',
            'parameters' => ['type' => 'object', 'properties' => ['category' => ['type' => 'string', 'description' => 'Optional category filter']]],
        ]],
        ['type' => 'function', 'function' => [
            'name' => 'check_availability',
            'description' => 'Check reservation availability for a specific date.',
            'parameters' => ['type' => 'object', 'properties' => ['date' => ['type' => 'string', 'description' => 'Date in YYYY-MM-DD format']], 'required' => ['date']],
        ]],
        ['type' => 'function', 'function' => [
            'name' => 'get_recommendation',
            'description' => 'Get AI food pairing recommendations for a dish or guest preference.',
            'parameters' => ['type' => 'object', 'properties' => ['item' => ['type' => 'string', 'description' => 'A dish name or preference']], 'required' => ['item']],
        ]],
    ];
}

/* ---------------------------------------------------------------------------
 * Request handling (JSON-RPC 2.0).
 * ------------------------------------------------------------------------- */

$req    = a2a_read_request();
$id     = $req['id'] ?? null;
$method = $req['method'] ?? '';

if ($method !== 'message/send') {
    a2a_error($id, -32601, 'Method not found. This agent supports: message/send');
}

$params = $req['params'] ?? [];
$text   = a2a_extract_text($params);
if ($text === '') {
    a2a_error($id, -32602, 'Invalid params: no text message provided');
}
if (strlen($text) > 500) {
    a2a_error($id, -32602, 'Invalid params: message too long');
}

$context_id = $params['message']['contextId'] ?? '';

// Route the message to a skill via Groq tool-calling.
$routing = [
    ['role' => 'system', 'content' => 'You route guest questions for ' . RESTAURANT_NAME . '. Call exactly one tool that best answers the question.'],
    ['role' => 'user', 'content' => $text],
];
$calls = groq_tool_call($routing, a2a_tools(), 'llama-3.3-70b-versatile');

// No tool selected → answer directly from restaurant info + menu.
if (empty($calls)) {
    $reply = groq_chat([
        ['role' => 'system', 'content' => "You are a concierge for " . RESTAURANT_NAME . ". Answer briefly using this info:\n" . skill_get_info() . "\n" . get_menu_context()],
        ['role' => 'user', 'content' => $text],
    ], 'llama-3.3-70b-versatile', 300);
    a2a_result($id, a2a_task($reply !== '' ? $reply : 'Sorry, I could not process that request.', $context_id));
}

$fn   = $calls[0]['function']['name'] ?? '';
$args = json_decode($calls[0]['function']['arguments'] ?? '{}', true) ?: [];

switch ($fn) {
    case 'get_info':           $out = skill_get_info(); break;
    case 'get_menu':           $out = skill_get_menu($args['category'] ?? ''); break;
    case 'check_availability': $out = skill_check_availability($args['date'] ?? ''); break;
    case 'get_recommendation': $out = skill_get_recommendation($args['item'] ?? ''); break;
    default:                   $out = 'Unknown skill requested.';
}

a2a_result($id, a2a_task($out, $context_id));
