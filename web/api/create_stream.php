<?php
require_once __DIR__ . '/../common/models.php';
require_once __DIR__ . '/../common/auth.php';
require_once __DIR__ . '/../common/rest_api.php';
require_method('POST');

$user = require_auth();
$data = get_json_input();

$title = trim($data['title'] ?? '');
$isPublic = (bool)($data['is_public'] ?? false);

if ($title === '' || mb_strlen($title) > 100) {
    json_response(['error' => 'Title must be between 1 and 100 characters'], 400);
}

$stream = Stream::create((int)$user['id'], $title, $isPublic);

json_response([
    'stream' => array_merge($stream->toPublicArray(), [
        'stream_key' => $stream->stream_key,
    ]),
], 201);
