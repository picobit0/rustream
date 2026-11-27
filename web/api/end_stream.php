<?php
require_once __DIR__ . '/../common/models.php';
require_once __DIR__ . '/../common/auth.php';
require_once __DIR__ . '/../common/rest_api.php';
require_method('POST');

$user = require_auth();
$data = get_json_input();

$link = trim($data['link'] ?? '');
if ($link === '') {
    json_response(['error' => 'Stream link is required'], 400);
}

$stream = Stream::findByLink($link);
if (!$stream) {
    json_response(['error' => 'Stream not found'], 404);
}

if ($stream->user_id !== (int)$user['id']) {
    json_response(['error' => 'Forbidden'], 403);
}

$stream->setLive(false);

json_response([
    'status' => 'ended',
    'stream' => $stream->toPublicArray(),
]);
