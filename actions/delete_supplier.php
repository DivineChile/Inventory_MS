<?php
// delete_supplier.php
include '../config/db.php'; // Your DB connection file

header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize supplier_id
    $supplier_id = isset($_POST['supplier_id']) ? intval($_POST['supplier_id']) : 0;

    if ($supplier_id > 0) {
        try {
            // Check if supplier exists
            $stmt = $conn->prepare("SELECT * FROM suppliers WHERE supplier_id = ?");
            $stmt->bind_param("i", $supplier_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 0) {
                echo json_encode(["status" => "error", "message" => "Supplier not found"]);
                exit;
            }

            // Check if supplier is linked to products
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM products WHERE supplier_id = ?");
            $stmt->bind_param("i", $supplier_id);
            $stmt->execute();
            $countResult = $stmt->get_result()->fetch_assoc();

            if ($countResult['count'] > 0) {
                echo json_encode(["status" => "error", "message" => "Supplier is linked to products and cannot be deleted"]);
                exit;
            }

            // Delete supplier
            $stmt = $conn->prepare("DELETE FROM suppliers WHERE id = ?");
            $stmt->bind_param("i", $supplier_id);

            if ($stmt->execute()) {
                echo json_encode(["status" => "success", "message" => "Supplier deleted successfully"]);
            } else {
                echo json_encode(["status" => "error", "message" => "Failed to delete supplier"]);
            }

        } catch (Exception $e) {
            echo json_encode(["status" => "error", "message" => $e->getMessage()]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid supplier ID"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}
