<?php

$conn = new mysqli("localhost", "root", "", "ccat_db");

if ($conn->connect_error) {
    http_response_code(500);

    echo json_encode([
        "status" => "error",
        "message" => "Database connection failed"
    ]);
    exit();
}