<?php
require_once __DIR__ . '/../common/models.php';
require_once __DIR__ . '/../common/rest_api.php';
require_method('POST');

$data = get_json_input();
$login = trim($data['login'] ?? '');
$password = $data['password'] ?? '';

if (strlen($login) < 3 || strlen($login) > 20 || !preg_match('/^[a-zA-Z0-9_]+$/', $login)) {
    json_response(['error' => 'Login must be 3-20 alphanumeric characters'], 400);
}

if (strlen($password) < 6) {
    json_response(['error' => 'Password must be at least 6 characters'], 400);
}

$user = User::create($login, $password);
if (!$user) {
    json_response(['error' => 'Login is already taken'], 409);
}

$ttl = 86400;
$session = Session::create($user->id, $ttl);
set_session_cookie($session->id, $ttl);

json_response([
    'user' => [
        'id'    => $user->id,
        'login' => $user->login,
    ],
], 201);
