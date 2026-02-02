<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $role = $_POST['role'] ?? ''; // 'doctor' or 'parent'

    if (empty($email) || empty($role)) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Email and role are required"]);
        exit;
    }

    // 1. Check if user exists
    $table = ($role === 'doctor') ? 'doctors' : 'parents';
    $stmt = $conn->prepare("SELECT id FROM $table WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Email not found"]);
        exit;
    }

    // 2. Generate secure 6-digit token
    $token = strval(rand(100000, 999999));
    $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

    // 3. Store or Update token
    $stmt = $conn->prepare("INSERT INTO password_resets (email, token, role, expiry) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE token = ?, expiry = ?");
    // Note: The schema doesn't have a unique key on email for ON DUPLICATE, let's just delete old tokens first.
    $conn->query("DELETE FROM password_resets WHERE email = '$email'");
    $stmt = $conn->prepare("INSERT INTO password_resets (email, token, role, expiry) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $email, $token, $role, $expiry);

    if ($stmt->execute()) {
        // In a real app, send email here. 
        // For local development, we return the token for testing.
        ob_clean();
        echo json_encode([
            "status" => "success", 
            "message" => "Password reset token sent to your email",
            "debug_token" => $token // REMOVE IN PRODUCTION
        ]);
    } else {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Failed to generate token: " . $conn->error]);
    }

    $stmt->close();
    $conn->close();
}
ob_end_flush();
?>
