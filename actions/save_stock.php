<?php
include '../config/db.php';

// If you're sending JSON instead of form-data, use this:
// $data = json_decode(file_get_contents("php://input"), true);
// $_POST = $data;

// Validate action
if (!isset($_POST['action'])) {
    echo json_encode(['status' => 'error', 'message' => 'Missing action']);
    exit;
}

$action = $_POST['action'];

if ($action === 'save') {
    // Adding new product
    if (!isset($_POST['name']) || !isset($_POST['category_id']) || !isset($_POST['supplier_id']) || !isset($_POST['quantity']) || !isset($_POST['price'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields for save']);
        exit;
    }

    $name = $_POST['name'];
    $category_id = intval($_POST['category_id']);
    $supplier_id = intval($_POST['supplier_id']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);
    $status = $_POST['status'] ?? 'Available';

    $sql = "INSERT INTO products (name, category_id, supplier_id, quantity, price, date_added, status) VALUES (?, ?, ?, ?, ?, NOW(), ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siiids", $name, $category_id, $supplier_id, $quantity, $price, $status);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Product added successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add product']);
    }

    $stmt->close();

} elseif ($action === 'update') {
    // Updating existing stock
    if (!isset($_POST['id']) || !isset($_POST['quantity']) || !isset($_POST['price'])) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields for update']);
        exit;
    }

    $id = intval($_POST['id']);
    $quantity = intval($_POST['quantity']);
    $price = floatval($_POST['price']);

    $sql = "UPDATE products SET quantity = ?, price = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("idi", $quantity, $price, $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Stock updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update stock']);
    }

    $stmt->close();

} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
}

$conn->close();
