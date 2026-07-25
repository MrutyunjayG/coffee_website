<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=utf-8");

include "config.php";

// Disable warnings that break JSON
error_reporting(0);

$sql = "SELECT id, name, price, category, description FROM menu WHERE is_available = 1";
$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        "success" => false,
        "message" => "Database error: " . $conn->error
    ]);
    exit;
}

$menu = [];
while ($row = $result->fetch_assoc()) {
    $menu[] = $row;
}

// Send clean JSON (no extra whitespace)
echo json_encode([
    "success" => true,
    "menu" => $menu
], JSON_UNESCAPED_UNICODE);

// Important: Stop script immediately
exit;
?>
