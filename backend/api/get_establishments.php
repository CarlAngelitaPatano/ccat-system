<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: http://localhost:3000");

include "../db.php";

$sql = "SELECT sentiment, COUNT(*) as total 
        FROM feedback 
        GROUP BY sentiment";

$result = mysqli_query($conn, $sql);

$data = [
    "Positive" => 0,
    "Neutral" => 0,
    "Negative" => 0
];

while ($row = mysqli_fetch_assoc($result)) {
    $data[$row["sentiment"]] = (int)$row["total"];
}

echo json_encode($data);
?>