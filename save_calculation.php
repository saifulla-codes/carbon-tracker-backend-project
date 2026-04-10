<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$data = json_decode(file_get_contents("php://input"), true);

$electricity = $data["electricity"];
$travel = $data["travel"];
$total = ($electricity * 0.5) + ($travel * 0.2);

echo json_encode([
    "success" => true, 
    "total" => $total, 
    "message" => "Your carbon footprint: " . round($total, 2) . " kg CO₂"
]);
?>
