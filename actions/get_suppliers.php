<?php
include "../config/db.php";

header('Content-Type: application/json');

// Fetch all suppliers
$sql = "SELECT supplier_id, supplier_name, contact_name, phone, email, address, created_at
        FROM suppliers
        ORDER BY created_at DESC";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(["status" => "error", "message" => $conn->error]);
    exit;
}

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data);

$conn->close();
