<?php
include '../config/db.php'; // DB connection

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;

    if ($id <= 0) {
        echo json_encode(["status" => "error", "message" => "Invalid user ID."]);
        exit;
    }

    // Check if user exists and role is clerk
    $check = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["status" => "error", "message" => "User not found."]);
        exit;
    }

    $user = $result->fetch_assoc();
    if ($user['role'] !== 'clerk') {
        echo json_encode(["status" => "error", "message" => "Only clerks can be deleted."]);
        exit;
    }

    // Delete user
    $delete = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'clerk'");
    $delete->bind_param("i", $id);

    if ($delete->execute()) {
        echo json_encode(["status" => "success", "message" => "Clerk deleted successfully."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete clerk."]);
    }

    $delete->close();
    $check->close();
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>
