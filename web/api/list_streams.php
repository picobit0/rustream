<?php
require_once __DIR__ . '/../common/models.php';
require_once __DIR__ . '/../common/rest_api.php';
require_method('GET');

$limit = isset($_GET['limit']) ? min(max((int)$_GET['limit'], 1), 100) : 50;
$streams = Stream::getPublicLive($limit);

json_response([
    'streams' => array_map(fn(Stream $s) => $s->toPublicArray(), $streams),
]);
