<?php
require_once dirname(__DIR__) . '/config.php';

function groq_chat(array $messages, string $model = '', int $max_tokens = 400): string {
    $payload = [
        'model'      => $model ?: GROQ_MODEL,
        'messages'   => $messages,
        'max_tokens' => $max_tokens,
    ];

    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . GROQ_API_KEY,
            'Content-Type: application/json',
        ],
    ]);

    $body = curl_exec($ch);
    $http  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error || $http !== 200) return '';

    $data = json_decode($body, true);
    return $data['choices'][0]['message']['content'] ?? '';
}

function groq_tool_call(array $messages, array $tools, string $model = ''): array {
    $payload = [
        'model'    => $model ?: GROQ_MODEL,
        'messages' => $messages,
        'tools'    => $tools,
    ];

    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . GROQ_API_KEY,
            'Content-Type: application/json',
        ],
    ]);

    $body = curl_exec($ch);
    $http  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error || $http !== 200) return [];

    $data = json_decode($body, true);
    return $data['choices'][0]['message']['tool_calls'] ?? [];
}
