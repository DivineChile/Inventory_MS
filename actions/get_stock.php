<?php
require_once '../config/db.php';

$search = $_GET['search'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

$sql = "SELECT 
    p.id, 
    p.name, 
    c.category_name AS category, 
    s.supplier_name AS supplier, 
    p.quantity, 
    p.price
FROM products p
JOIN categories c 
    ON c.category_id = p.category_id
JOIN suppliers s 
    ON s.supplier_id = p.supplier_id
WHERE p.name LIKE ?
ORDER BY p.id DESC
LIMIT ? OFFSET ?
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL error: " . $conn->error);
}

$like = "%$search%";
$stmt->bind_param("sii", $like, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$rows = [];
while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
}

echo json_encode($rows);
