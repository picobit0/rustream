<?php
require_once __DIR__ . '/../common/models.php';
require_once __DIR__ . '/../common/rest_api.php';
require_method('GET');

$link = trim($_GET['link'] ?? '');
if ($link === '') {
    json_response(['error' => 'Missing link parameter'], 400);
}

$stream = Stream::findByLink($link);
if (!$stream) {
    json_response(['error' => 'Stream not found'], 404);
}

json_response([
    'stream' => $stream->toPublicArray(),
]);
