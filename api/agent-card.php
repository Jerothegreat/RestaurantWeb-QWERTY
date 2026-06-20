<?php
/**
 * A2A Agent Card (dynamic). Source of truth, built from config so it stays
 * correct across deployments. Discoverable at /api/agent-card.php, and (via
 * an Apache rewrite in production) at the standard /.well-known/agent.json.
 */
require_once dirname(__DIR__) . '/config.php';
header('Content-Type: application/json');

echo json_encode([
    'protocolVersion'   => '0.2.5',
    'name'              => A2A_AGENT_NAME,
    'description'       => 'AI concierge for ' . RESTAURANT_NAME . ' — menu, availability, recommendations, and restaurant info.',
    'url'              => A2A_BASE_URL . '/api/a2a.php',
    'version'          => '1.0.0',
    'capabilities'     => ['streaming' => false, 'pushNotifications' => false],
    'defaultInputModes'  => ['text'],
    'defaultOutputModes' => ['text'],
    'skills' => [
        ['id' => 'get_info',           'name' => 'Restaurant Info', 'description' => 'Name, address, phone, email, and opening hours.', 'tags' => ['info']],
        ['id' => 'get_menu',           'name' => 'Menu',            'description' => 'Current menu, optionally filtered by category.',     'tags' => ['menu']],
        ['id' => 'check_availability', 'name' => 'Availability',    'description' => 'Reservation availability for a given date.',         'tags' => ['booking']],
        ['id' => 'get_recommendation', 'name' => 'Recommendations', 'description' => 'AI food pairing suggestions.',                       'tags' => ['ai']],
    ],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
