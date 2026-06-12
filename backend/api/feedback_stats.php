<?php
include("../config/db.php");

$positive = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM feedback WHERE rating >= 4"));
$neutral  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM feedback WHERE rating = 3"));
$negative = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM feedback WHERE rating <= 2"));

echo json_encode([
  "positive" => $positive['count'] ?? 0,
  "neutral" => $neutral['count'] ?? 0,
  "negative" => $negative['count'] ?? 0
]);
?>