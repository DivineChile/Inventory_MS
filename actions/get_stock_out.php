<?php
session_start();
include "../config/db.php";

header('Content-Type: application/json');

// Fetch stock out records with product & user names
$sql = "SELECT so.stock_out_id, so.product_id, p.name AS product_name, so.quantity, so.sold_price, 
               so.customer_name, so.date_sold,
               u.full_name AS sold_by_name
        FROM stock_out so
        JOIN products p ON so.product_id = p.id
        LEFT JOIN users u ON so.sold_by = u.id
        ORDER BY so.date_sold DESC";

$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);
