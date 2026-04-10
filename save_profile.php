<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$data = json_decode(file_get_contents("php://input"), true);

$name = $data["name"];
$email = $data["email"];

// Just return success without database
echo json_encode([
    "success" => true, 
    "message" => "Welcome $name! Your email $email was received!"
]);
?>
