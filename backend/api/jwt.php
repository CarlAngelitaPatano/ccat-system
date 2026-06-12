<?php
require __DIR__ . "/../vendor/autoload.php";

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// 🔥 STRONG SECRET KEY (MUST BE LONG)
$SECRET_KEY = "ccat_super_secure_jwt_key_2026_ultra_safe_hash_9x7k2p1m8";

function createJWT($user) {
    global $SECRET_KEY;

    $payload = [
        "user" => $user,
        "iat" => time(),
        "exp" => time() + 3600
    ];

    return JWT::encode($payload, $SECRET_KEY, 'HS256');
}

function verifyJWT($token) {
    global $SECRET_KEY;

    try {
        return JWT::decode($token, new Key($SECRET_KEY, 'HS256'));
    } catch (Exception $e) {
        return null;
    }
}
?>