<?php
session_start();
header('Content-Type: application/json');
require_once "../config/db.php";

// Only admin can manage clerks
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$id        = isset($_POST['id']) ? trim($_POST['id']) : '';
$full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
$email     = isset($_POST['email']) ? trim($_POST['email']) : '';
$password  = isset($_POST['password']) ? trim($_POST['password']) : '';
$status    = isset($_POST['status']) ? trim($_POST['status']) : 'active';
$role      = 'clerk'; // This page only manages clerks

// Validation
if ($full_name === '' || $email === '') {
    echo json_encode(["status" => "error", "message" => "Full Name and Email are required."]);
    exit;
}

try {
    if ($id === '') {
        // ADD NEW CLERK
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkStmt->store_result();
        if ($checkStmt->num_rows > 0) {
            echo json_encode(["status" => "error", "message" => "Email already exists."]);
            exit;
        }

        if ($password === '') {
            echo json_encode(["status" => "error", "message" => "Password is required for new users."]);
            exit;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (full_name, email, password, role, status, created_at) 
             VALUES (?, ?, ?, ?, ?, NOW())"
        );
        $stmt->bind_param("sssss", $full_name, $email, $passwordHash, $role, $status);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "User added successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error adding user."]);
        }
    } else {
        // UPDATE CLERK
        if ($password !== '') {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare(
                "UPDATE users SET full_name = ?, email = ?, password = ?, status = ? WHERE id = ? AND role = ?"
            );
            $stmt->bind_param("ssssis", $full_name, $email, $passwordHash, $status, $id, $role);
        } else {
            $stmt = $conn->prepare(
                "UPDATE users SET full_name = ?, email = ?, status = ? WHERE id = ? AND role = ?"
            );
            $stmt->bind_param("sssis", $full_name, $email, $status, $id, $role);
        }

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "User updated successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error updating user."]);
        }
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
