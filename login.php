<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
session_start();

$data = json_decode(file_get_contents("php://input"), true);

$email = $data["email"];
$password = $data["password"];

$conn = new mysqli("localhost", "root", "", "carbon_tracker");

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database error"]);
    exit;
}

$result = $conn->query("SELECT id, name, password FROM users WHERE email='$email'");

if ($result->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "Email not found"]);
    exit;
}

$user = $result->fetch_assoc();
if (password_verify($password, $user["password"])) {
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["user_name"] = $user["name"];
    echo json_encode(["success" => true, "message" => "Login successful!", "name" => $user["name"]]);
} else {
    echo json_encode(["success" => false, "message" => "Wrong password"]);
}
$conn->close();
?>
