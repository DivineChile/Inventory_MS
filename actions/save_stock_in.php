<?php
include "../config/db.php";
session_start();

header('Content-Type: application/json');

// Validate request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$product_id     = intval($_POST['product_id'] ?? 0);
$quantity       = intval($_POST['quantity'] ?? 0);
$cost_price     = floatval($_POST['cost_price'] ?? 0);
$date_received  = $_POST['date_received'] ?? date('Y-m-d');
$received_by    = intval($_POST['received_by'] ?? 0);

if (!$product_id || !$quantity || !$cost_price || !$received_by) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

// Start transaction
$conn->begin_transaction();

try {
    // 1️⃣ Insert into stock_in log
    $stmt = $conn->prepare("
        INSERT INTO stock_in (product_id, quantity, cost_price, date_received, received_by)
        VALUES (?, ?, ?, NOW(), ?)
    ");
    $stmt->bind_param("iids", $product_id, $quantity, $cost_price, $received_by);

    if (!$stmt->execute()) {
        throw new Exception("Error inserting into stock_in: " . $stmt->error);
    }

    // 2️⃣ Update products table (increment quantity)
    $stmt2 = $conn->prepare("
        UPDATE products
        SET quantity = quantity + ?
        WHERE id = ?
    ");
    $stmt2->bind_param("ii", $quantity, $product_id);

    if (!$stmt2->execute()) {
        throw new Exception("Error updating products quantity: " . $stmt2->error);
    }

    // Commit transaction
    $conn->commit();

    echo json_encode([
        "status" => "success",
        "message" => "Stock-in recorded and product quantity updated successfully"
    ]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}

$conn->close();
