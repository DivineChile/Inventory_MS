<?php
session_start();
include "../config/db.php";

header('Content-Type: application/json');

// Only allow logged-in users
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

// Sanitize inputs
$supplier_id   = intval($_POST['supplier_id'] ?? 0);
$supplier_name = trim($_POST['supplier_name'] ?? '');
$contact_name  = trim($_POST['contact_name'] ?? '');
$phone         = trim($_POST['phone'] ?? '');
$email         = trim($_POST['email'] ?? '');
$address       = trim($_POST['address'] ?? '');

// Validation
if (empty($supplier_name)) {
    echo json_encode(["status" => "error", "message" => "Supplier name is required"]);
    exit;
}

// Insert or Update logic
if ($supplier_id > 0) {
    // UPDATE existing supplier
    $stmt = $conn->prepare("
        UPDATE suppliers 
        SET supplier_name = ?, contact_name = ?, phone = ?, email = ?, address = ?
        WHERE supplier_id = ?
    ");
    $stmt->bind_param("sssssi", $supplier_name, $contact_name, $phone, $email, $address, $supplier_id);
} else {
    // INSERT new supplier
    $stmt = $conn->prepare("
        INSERT INTO suppliers (supplier_name, contact_name, phone, email, address, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("sssss", $supplier_name, $contact_name, $phone, $email, $address);
}

if ($stmt->execute()) {
    echo json_encode([
        "status" => "success", 
        "message" => $supplier_id > 0 ? "Supplier updated successfully" : "Supplier added successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error", 
        "message" => "Database error: " . $conn->error
    ]);
}

$stmt->close();
$conn->close();
