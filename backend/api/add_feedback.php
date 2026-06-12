<?php
include("../db.php");

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

$data = json_decode(file_get_contents("php://input"));

$user = $data->user;
$place = $data->place;
$rating = $data->rating;
$comment = $data->comment;

$sql = "INSERT INTO feedback (user, place, rating, comment)
        VALUES ('$user', '$place', '$rating', '$comment')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error"]);
}
?>