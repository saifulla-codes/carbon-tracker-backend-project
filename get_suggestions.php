<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$suggestions = [
    ["title" => "💡 Use LED Bulbs", "description" => "Switch to LED lights to save 80% energy"],
    ["title" => "💧 Carry a Water Bottle", "description" => "Avoid plastic bottles by carrying your own"],
    ["title" => "🚌 Public Transport", "description" => "Use bus or train to reduce carbon by 30%"],
    ["title" => "🌳 Plant Trees", "description" => "One tree absorbs 22kg CO2 per year"],
    ["title" => "🔌 Unplug Devices", "description" => "Phantom energy wastes 10% of electricity"]
];

echo json_encode(["success" => true, "suggestions" => $suggestions]);
?>
