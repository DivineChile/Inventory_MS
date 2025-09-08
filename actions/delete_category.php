<?php
require_once "../config/db.php";
session_start();

if (!isset($_POST['id']) || empty($_POST['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid category ID.']);
    exit;
}

$id = intval($_POST['id']);

$stmt = $conn->prepare("DELETE FROM categories WHERE category_id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Category deleted successfully.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Error deleting category.']);
}

$stmt->close();
$conn->close();
