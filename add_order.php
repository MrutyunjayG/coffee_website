<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

include "config.php";

// Stop here if it's a preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON"]);
    exit;
}

$user_id        = $data['user_id'] ?? 0;
$customer_name  = $data['customer_name'] ?? '';
$customer_email = $data['customer_email'] ?? '';
$customer_phone = $data['customer_phone'] ?? '';
$total_amount   = $data['total_amount'] ?? 0;
$delivery_type  = $data['delivery_type'] ?? 'pickup';
$delivery_addr  = $data['delivery_address'] ?? '';
$items          = $data['items'] ?? [];

if (empty($user_id) || empty($items)) {
    echo json_encode(["success" => false, "message" => "Missing user or cart items"]);
    exit;
}

$conn->begin_transaction();

try {
    // Insert order
    $stmt = $conn->prepare("
        INSERT INTO orders (userId, customer_name, customer_email, customer_phone, total_amount, delivery_type, delivery_address)
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("isssdss", $user_id, $customer_name, $customer_email, $customer_phone, $total_amount, $delivery_type, $delivery_addr);
    
    if (!$stmt->execute()) {
        throw new Exception("Order insert failed: " . $stmt->error);
    }

    $orderId = $stmt->insert_id;
    $stmt->close();

    // Insert order items
    $itemStmt = $conn->prepare("
        INSERT INTO order_items (orderId, itemId, itemName, quantity, price, totalPrice)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    foreach ($items as $it) {
        $itemId    = $it['id'] ?? 0;
        $itemName  = $it['itemName'] ?? '';
        $quantity  = $it['quantity'] ?? 1;
        $price     = $it['price'] ?? 0;
        $total     = $it['totalPrice'] ?? 0;
        $itemStmt->bind_param("iisidd", $orderId, $itemId, $itemName, $quantity, $price, $total);
        if (!$itemStmt->execute()) {
            throw new Exception("Item insert failed: " . $itemStmt->error);
        }
    }

    $itemStmt->close();

    $conn->commit();

    echo json_encode([
        "success" => true,
        "message" => "Order created successfully",
        "order_id" => $orderId
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
}

$conn->close();
?>
