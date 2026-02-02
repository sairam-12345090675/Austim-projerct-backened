<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $password = $_POST['password'] ?? '';

    // Basic Validation
    if (empty($full_name) || empty($email) || empty($password)) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Full name, email and password are required"]);
        exit;
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM parents WHERE email = ?");
    
    if (!$stmt) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
        exit;
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Email already registered"]);
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO parents (full_name, email, mobile, password_hash) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $mobile, $password_hash);

        if ($stmt->execute()) {
            ob_clean();
            echo json_encode(["status" => "success", "message" => "Registration successful"]);
        } else {
            ob_clean();
            echo json_encode(["status" => "error", "message" => "Registration failed: " . $stmt->error]);
        }
    }

    $stmt->close();
    $conn->close();
} else {
    ob_clean();
    echo json_encode(["status" => "error", "message" => "Invalid Request Method. Use POST."]);
}
ob_end_flush();
?>
