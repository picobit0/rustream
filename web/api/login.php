<?php
require_once __DIR__ . '/../common/models.php';
require_once __DIR__ . '/../common/rest_api.php';
require_method('POST');

$data = get_json_input();
$login = trim($data['login'] ?? '');
$password = $data['password'] ?? '';

if ($login === '' || $password === '') {
    json_response(['error' => 'Login and password are required'], 400);
}

$user = User::findByLogin($login);

if (!$user || !$user->verifyPassword($password)) {
    json_response(['error' => 'Invalid login or password'], 401);
}

$ttl = 86400;
$session = Session::create($user->id, $ttl);
set_session_cookie($session->id, $ttl);

json_response([
    'user' => [
        'id'    => $user->id,
        'login' => $user->login,
    ],
    'token' => $session->id,
]);
