<?php
include 'config.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['order_id']) || !isset($data['status'])) {
    echo json_encode(["success" => false, "message" => "Invalid input"]);
    exit;
}

$orderId = intval($data['order_id']);
$status = $data['status'];

$stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?");
$stmt->bind_param("si", $status, $orderId);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Order updated"]);
} else {
    echo json_encode(["success" => false, "message" => "Database update failed"]);
}

$stmt->close();
$conn->close();
?>
