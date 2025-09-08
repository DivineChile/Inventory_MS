<?php
// get_stock_in.php
include "../config/db.php";

// Fetch stock_in data with product name and received_by user
$sql = "
    SELECT 
        si.stock_in_id,
        p.name AS product_name,
        si.quantity,
        si.cost_price,
        si.date_received,
        u.full_name AS received_by
    FROM stock_in si
    JOIN products p ON si.product_id = p.id
    LEFT JOIN users u ON si.received_by = u.id
    ORDER BY si.date_received DESC,  si.stock_in_id DESC
";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Query failed: ' . $conn->error
    ]);
    exit;
}

$stocks = [];
while ($row = $result->fetch_assoc()) {
    $stocks[] = $row;
}

echo json_encode($stocks);

$conn->close();
