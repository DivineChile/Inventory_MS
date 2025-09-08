<?php
include '../config/db.php';
header('Content-Type: application/json');

// Fetch products where stock is below reorder level
$sql = "SELECT id, name, quantity, reorder_level FROM products WHERE quantity <= reorder_level";
$result = $conn->query($sql);

$lowStock = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $lowStock[] = $row;
    }
}

// Return as JSON (frontend can display notifications)
echo json_encode($lowStock);
?>
