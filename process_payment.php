<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "config.php";

error_reporting(0);
ini_set('display_errors', 0);

try {
    $input = json_decode(file_get_contents("php://input"), true);
    if (!$input) throw new Exception("Invalid JSON input");

    $orderId = intval($input['orderId'] ?? 0);
    $name = trim($input['name'] ?? '');
    $email = trim($input['email'] ?? '');
    $phone = trim($input['phone'] ?? '');
    $cardNumber = trim($input['cardNumber'] ?? '');
    $expiry = trim($input['expiry'] ?? '');
    $cvv = trim($input['cvv'] ?? '');
    $amount = floatval($input['amount'] ?? 0);

    if (!$orderId || !$amount) {
        throw new Exception("Missing required fields");
    }

    // Get userId from the order
    $result = $conn->query("SELECT userId FROM orders WHERE id = $orderId");
    if ($result->num_rows === 0) {
        throw new Exception("Order not found");
    }
    $userRow = $result->fetch_assoc();
    $userId = intval($userRow['userId']);

    // Insert into payments table (match setup.sql columns)
    $stmt = $conn->prepare("INSERT INTO payments (orderId, userId, card_number, card_name, amount, payment_date, status)
                            VALUES (?, ?, ?, ?, ?, NOW(), 'completed')");
    $stmt->bind_param("iissd", $orderId, $userId, $cardNumber, $name, $amount);
    if (!$stmt->execute()) {
        throw new Exception("Database insert failed: " . $stmt->error);
    }

    // Update order payment status
    $update = $conn->prepare("UPDATE orders SET payment_status = 'paid' WHERE id = ?");
    $update->bind_param("i", $orderId);
    if (!$update->execute()) {
        throw new Exception("Order update failed: " . $update->error);
    }

    echo json_encode(["success" => true, "message" => "Payment successful"]);
    exit;

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
    exit;
}
