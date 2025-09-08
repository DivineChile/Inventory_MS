<?php
require_once "../config/db.php";

$sql = "SELECT category_id, category_name, description, created_at 
        FROM categories 
        ORDER BY created_at DESC";
$result = $conn->query($sql);

$categories = [];
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

header('Content-Type: application/json');
echo json_encode($categories);
