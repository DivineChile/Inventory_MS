<?php
// api/auth/register.php
require_once '../../config/db.php';

header('Content-Type: application/json'); // Force JSON output

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name     = trim($_POST['full_name'] ?? '');
    $role          = trim($_POST['role'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $raw_password  = $_POST['password'] ?? '';
    $status = 'active';
    $created_at = date('Y-m-d H:i:s');

    // Basic validation
    if (
        empty($full_name) || empty($role) || empty($email) || empty($raw_password)
    ) {
        echo json_encode(["success" => false, "message" => "All fields are required."]);
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Invalid email format."]);
        exit();
    }

    if (strlen($raw_password) < 6) {
        echo json_encode(["success" => false, "message" => "Password must be at least 6 characters."]);
        exit();
    }

    $password = password_hash($raw_password, PASSWORD_DEFAULT);

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Email already registered."]);
        exit();
    }
    $stmt->close();

    // Insert user
    $query = "INSERT INTO users (full_name, email, password, role, status, created_at)
              VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssss", $full_name, $email, $password, $role, $status, $created_at);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Registration successful!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error: " . $conn->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
}
?>
