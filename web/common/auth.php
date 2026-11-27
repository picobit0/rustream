<?php
require_once __DIR__ . '/db.php';

function get_authenticated_user(): ?array {
    $token = $_COOKIE['session_id'] ?? null;

    // Fallback to Authorization header if not using cookies
    if (!$token && isset($_SERVER['HTTP_AUTHORIZATION'])) {
        if (preg_match('/Bearer\s+(\S+)/', $_SERVER['HTTP_AUTHORIZATION'], $matches)) {
            $token = $matches[1];
        }
    }

    if (!$token) {
        return null;
    }

    $db = get_db();
    $stmt = $db->prepare("
        SELECT u.id, u.login 
        FROM sessions s
        JOIN users u ON s.user_id = u.id
        WHERE s.id = ? AND s.expires_at > NOW()
        LIMIT 1
    ");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $user ?: null;
}

function require_auth(): array {
    $user = get_authenticated_user();
    if (!$user) {
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
    return $user;
}
