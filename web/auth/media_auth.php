<?php
require_once __DIR__ . '/../common/models.php';

$payload = json_decode(file_get_contents('php://input'), true);
if (!$payload) {
    http_response_code(400);
    exit;
}

$action = $payload['action'] ?? '';
$path   = $payload['path'] ?? '';
$query  = $payload['query'] ?? '';

$ip = $payload['ip'] ?? '';
if (in_array($ip, ['127.0.0.1', '::1'], true)) {
    http_response_code(200);
    exit;
}

if (!preg_match('#^live/([a-zA-Z0-9]+)$#', $path, $matches)) {
    http_response_code(403);
    exit;
}

$link = $matches[1];
$stream = Stream::findByLink($link);

if (!$stream) {
    http_response_code(404);
    exit;
}

parse_str($query, $queryParams);

if ($action === 'publish') {
    $providedKey = $queryParams['key'] ?? '';
    if (hash_equals($stream->stream_key, $providedKey)) {
        http_response_code(200);
        exit;
    }
    http_response_code(403);
    exit;
}

if ($action === 'read' || $action === 'playback') {
    http_response_code(200);
    exit;
}

http_response_code(403);
