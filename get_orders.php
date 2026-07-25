<?php
// get_orders.php  (REPLACE file)
header("Content-Type: application/json; charset=utf-8");
require_once "config.php";

try {
    // Query all orders + items (mysqli)
    $sql = "
        SELECT 
            o.id AS order_id,
            o.userId,
            o.customer_name,
            o.customer_email,
            o.customer_phone,
            o.total_amount,
            o.delivery_type,
            o.delivery_address,
            o.status,
            o.payment_status,
            o.created_at,
            oi.itemId,
            oi.itemName,
            oi.quantity,
            oi.price,
            oi.totalPrice
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.orderId
        ORDER BY o.created_at DESC
    ";

    $result = $conn->query($sql);
    if ($result === false) {
        throw new Exception("DB error: " . $conn->error);
    }

    $rows = [];
    while ($r = $result->fetch_assoc()) {
        $rows[] = $r;
    }

    if (empty($rows)) {
        echo json_encode(["success" => true, "orders" => []]);
        exit;
    }

    // Group items into orders
    $orders = [];
    foreach ($rows as $row) {
        $id = (int)$row['order_id'];
        if (!isset($orders[$id])) {
            $orders[$id] = [
                "id" => $id,
                "userId" => (int)$row["userId"],
                "customer_name" => $row["customer_name"],
                "customer_email" => $row["customer_email"],
                "customer_phone" => $row["customer_phone"],
                "total_amount" => (float)$row["total_amount"],
                "delivery_type" => $row["delivery_type"],
                "delivery_address" => $row["delivery_address"],
                "status" => $row["status"],
                "paymentStatus" => $row["payment_status"],
                "created_at" => $row["created_at"],
                "items" => []
            ];
        }

        if (!empty($row["itemId"])) {
            $orders[$id]["items"][] = [
                "itemId" => (int)$row["itemId"],
                "itemName" => $row["itemName"],
                "quantity" => (int)$row["quantity"],
                "price" => (float)$row["price"],
                "totalPrice" => (float)$row["totalPrice"]
            ];
        }
    }

    // Return numeric-indexed array
    echo json_encode(["success" => true, "orders" => array_values($orders)], JSON_UNESCAPED_UNICODE);
    exit;
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Error fetching orders: " . $e->getMessage()]);
    exit;
}
