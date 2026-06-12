<?php
include("../db.php");

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

$data = json_decode(file_get_contents("php://input"));

$username = $data->username ?? '';
$password = $data->password ?? '';

if ($username == "" || $password == "") {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

$check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
if (mysqli_num_rows($check) > 0) {
    echo json_encode(["status" => "error", "message" => "User exists"]);
    exit;
}

// ✅ DEFAULT ROLE = USER
$insert = mysqli_query($conn,
    "INSERT INTO users (username, password, role)
     VALUES ('$username', '$password', 'user')"
);

echo json_encode(["status" => $insert ? "success" : "error"]);
?>