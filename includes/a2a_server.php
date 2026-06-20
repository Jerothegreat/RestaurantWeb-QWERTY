<?php
/**
 * Portable A2A (Agent-to-Agent) server helper — JSON-RPC 2.0 over HTTP.
 *
 * This file is PROJECT-AGNOSTIC. Copy it into any PHP project as-is.
 * Your endpoint supplies the skills + agent card; this file is just the plumbing:
 * reading the JSON-RPC request, and building spec-shaped A2A responses.
 *
 * A2A spec: https://google.github.io/A2A/  (core method handled here: message/send)
 */

/** Read and decode the incoming JSON-RPC request body. */
function a2a_read_request(): array {
    return json_decode(file_get_contents('php://input'), true) ?: [];
}

/** Emit a JSON-RPC 2.0 success response and stop. */
function a2a_result($id, array $result): void {
    header('Content-Type: application/json');
    echo json_encode(['jsonrpc' => '2.0', 'id' => $id, 'result' => $result]);
    exit;
}

/** Emit a JSON-RPC 2.0 error response and stop. */
function a2a_error($id, int $code, string $message): void {
    header('Content-Type: application/json');
    echo json_encode(['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]]);
    exit;
}

/**
 * Build an A2A Task object: completed status + a single text artifact.
 * This is the minimal synchronous result shape an A2A client expects back.
 */
function a2a_task(string $text, string $context_id = ''): array {
    return [
        'kind'      => 'task',
        'id'        => bin2hex(random_bytes(8)),
        'contextId' => $context_id ?: bin2hex(random_bytes(8)),
        'status'    => ['state' => 'completed'],
        'artifacts' => [[
            'artifactId' => bin2hex(random_bytes(8)),
            'parts'      => [['kind' => 'text', 'text' => $text]],
        ]],
    ];
}

/** Pull the first text part out of a message/send params object. */
function a2a_extract_text(array $params): string {
    foreach ($params['message']['parts'] ?? [] as $part) {
        if (($part['kind'] ?? '') === 'text') {
            return trim($part['text'] ?? '');
        }
    }
    return '';
}
