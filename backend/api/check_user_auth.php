<?php
include("../db.php");

// IMPORTANT HEADERS FOR CORS + JSON
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");

// HANDLE PRE-FLIGHT REQUEST (IMPORTANT FOR FETCH)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// GET TOKEN FROM HEADER
$headers = getallheaders();
$token = $headers['Authorization'] ?? '';

if (!$token) {
    echo json_encode([
        "authenticated" => false,
        "message" => "No token provided"
    ]);
    exit;
}

// SIMPLE AUTH (TOKEN = USERNAME)
$username = $token;

// CHECK USER IN DATABASE
$sql = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {

    $user = mysqli_fetch_assoc($result);

    echo json_encode([
        "authenticated" => true,
        "user" => $user['username']
    ]);

} else {
    echo json_encode([
        "authenticated" => false,
        "message" => "Invalid token"
    ]);
}
?>