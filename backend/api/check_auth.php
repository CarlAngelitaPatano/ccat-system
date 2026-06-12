<?php
// ================= CORS FIX (MUST BE FIRST) =================
header("Access-Control-Allow-Origin: http://localhost:3000");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
// ============================================================

require __DIR__ . "/jwt.php";

error_reporting(0);
ini_set('display_errors', 0);

$headers = getallheaders();
$token = $headers['Authorization'] ?? '';

if (!$token) {
    echo json_encode([
        "authenticated" => false
    ]);
    exit;
}

$user = verifyJWT($token);

if ($user) {
    echo json_encode([
        "authenticated" => true,
        "user" => $user->user
    ]);
} else {
    echo json_encode([
        "authenticated" => false
    ]);
}
?>