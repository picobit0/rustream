<?php
require_once __DIR__ . '/../common/models.php';
require_once __DIR__ . '/../common/auth.php';
require_once __DIR__ . '/../common/rest_api.php';
require_method('GET');

$user = require_auth();
json_response([
    'id' => $user['id'],
    'login' => $user['login']
]);
