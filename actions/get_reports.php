<?php
header("Content-Type: application/json");
require_once "../config/db.php"; // mysqli connection in $conn

$response = ["success" => false, "reports" => []];

try {
    // Total products
    $totalProducts = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()["total"];

    // Total categories
    $totalCategories = $conn->query("SELECT COUNT(*) AS total FROM categories")->fetch_assoc()["total"];

    // Total suppliers
    $totalSuppliers = $conn->query("SELECT COUNT(*) AS total FROM suppliers")->fetch_assoc()["total"];

    // Total stock in quantity
    $totalStockIn = $conn->query("SELECT COALESCE(SUM(quantity),0) AS total FROM stock_in")->fetch_assoc()["total"];

    // Total stock out quantity
    $totalStockOut = $conn->query("SELECT COALESCE(SUM(quantity),0) AS total FROM stock_out")->fetch_assoc()["total"];

    // Total revenue from sold products
    $totalRevenue = $conn->query("SELECT COALESCE(SUM(quantity * sold_price),0) AS total FROM stock_out")->fetch_assoc()["total"];

    $response["success"] = true;
    $response["reports"] = [
        "Total Products" => $totalProducts,
        "Total Categories" => $totalCategories,
        "Total Suppliers" => $totalSuppliers,
        "Total Stock In" => $totalStockIn,
        "Total Stock Out" => $totalStockOut,
        "Total Revenue (₦)" => $totalRevenue
    ];

} catch (Exception $e) {
    $response["message"] = "Error fetching reports: " . $e->getMessage();
}

echo json_encode($response);
