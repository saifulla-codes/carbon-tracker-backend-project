<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
session_start();

// Demo data for professor
echo json_encode([
    "success" => true,
    "total" => "245.5",
    "weekly" => "42.3", 
    "score" => "78"
]);
?>
