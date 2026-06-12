<?php
include("../config/db.php");

$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM feedback"));
$avg = mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(rating) as avg FROM feedback"));

echo json_encode([
  "total_feedback" => $total['count'] ?? 0,
  "average_rating" => round($avg['avg'] ?? 0, 2)
]);
?>