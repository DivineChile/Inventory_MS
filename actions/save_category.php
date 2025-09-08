<?php
require_once "../config/db.php";
session_start();

$category_id   = isset($_POST['category_id']) ? trim($_POST['category_id']) : '';
$category_name = trim($_POST['category_name']);
$description   = trim($_POST['description'] ?? '');

if (empty($category_name)) {
    echo json_encode(['status' => 'error', 'message' => 'Category name is required.']);
    exit;
}

if ($category_id) {
    // UPDATE
    $stmt = $conn->prepare("UPDATE categories SET category_name=?, description=? WHERE category_id=?");
    $stmt->bind_param("ssi", $category_name, $description, $category_id);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Category updated successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error updating category.']);
    }
    $stmt->close();
} else {
    // INSERT
    $stmt = $conn->prepare("INSERT INTO categories (category_name, description, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $category_name, $description);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Category added successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error adding category.']);
    }
    $stmt->close();
}

$conn->close();
