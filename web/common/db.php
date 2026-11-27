<?php
function get_db(): mysqli {
    static $conn = null;

    if ($conn === null) {
        $host = getenv('DB_HOST') ?: 'db';
        $user = getenv('DB_USER') ?: 'user';
        $pass = getenv('DB_PASS') ?: 'password';
        $name = getenv('DB_NAME') ?: 'appDB';

        $conn = new mysqli($host, $user, $pass, $name);
        $conn->set_charset('utf8mb4');
    }

    return $conn;
}
