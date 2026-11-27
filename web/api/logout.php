<?php
require_once __DIR__ . '/../common/models.php';
require_once __DIR__ . '/../common/rest_api.php';
require_method('POST');

$token = $_COOKIE['session_id'] ?? null;

if (!$token && isset($_SERVER['HTTP_AUTHORIZATION'])) {
    if (preg_match('/Bearer\s+(\S+)/', $_SERVER['HTTP_AUTHORIZATION'], $matches)) {
        $token = $matches[1];
    }
}

if ($token) {
    Session::delete($token);
}

clear_session_cookie();
json_response(['status' => 'logged_out']);
