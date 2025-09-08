<?php
session_start();
include "../config/db.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

// Validate fields
$product_id = intval($_POST['product_id'] ?? 0);
$quantity = intval($_POST['quantity'] ?? 0);
$sold_price = floatval($_POST['sold_price'] ?? 0);
$customer_name = trim($_POST['customer_name'] ?? '');
$sold_by = intval($_POST['sold_by'] ?? $_SESSION['user_id']);

if ($product_id <= 0 || $quantity <= 0 || $sold_price <= 0 || empty($customer_name)) {
    echo json_encode(["status" => "error", "message" => "Invalid form data"]);
    exit;
}

// Check available stock
$stock_check = $conn->prepare("SELECT quantity FROM products WHERE id = ?");
$stock_check->bind_param("i", $product_id);
$stock_check->execute();
$stock_check->bind_result($available_stock);
$stock_check->fetch();
$stock_check->close();

if ($available_stock === null) {
    echo json_encode(["status" => "error", "message" => "Product not found"]);
    exit;
}

if ($available_stock < $quantity) {
    echo json_encode(["status" => "error", "message" => "Not enough stock available"]);
    exit;
}

// Insert stock out record with current timestamp
$insert = $conn->prepare("
    INSERT INTO stock_out (product_id, quantity, sold_price, customer_name, sold_by, date_sold) 
    VALUES (?, ?, ?, ?, ?, NOW())
");
$insert->bind_param("iidsi", $product_id, $quantity, $sold_price, $customer_name, $sold_by);

if ($insert->execute()) {
    // Deduct from products table
    $update_stock = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id = ?");
    $update_stock->bind_param("ii", $quantity, $product_id);
    $update_stock->execute();
    $update_stock->close();

    echo json_encode(["status" => "success", "message" => "Stock out saved successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to save stock out"]);
}

$insert->close();
$conn->close();
