<?php
include "../config/db.php";

header('Content-Type: application/json');

// Fetch all users
$sql = "SELECT id, full_name, email, role, status, created_at 
        FROM users 
        WHERE role = 'clerk'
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
