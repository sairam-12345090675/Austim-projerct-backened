<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $token = $_POST['token'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $role = $_POST['role'] ?? ''; // 'doctor' or 'parent'

    if (empty($email) || empty($token) || empty($new_password) || empty($role)) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "All fields are required"]);
        exit;
    }

    // 1. Verify token
    $stmt = $conn->prepare("SELECT id FROM password_resets WHERE email = ? AND token = ? AND role = ? AND expiry > NOW()");
    $stmt->bind_param("sss", $email, $token, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Invalid or expired token"]);
        exit;
    }

    // 2. Update password
    $table = ($role === 'doctor') ? 'doctors' : 'parents';
    $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("UPDATE $table SET password_hash = ? WHERE email = ?");
    $stmt->bind_param("ss", $password_hash, $email);

    if ($stmt->execute()) {
        // 3. Clear token
        $conn->query("DELETE FROM password_resets WHERE email = '$email'");
        ob_clean();
        echo json_encode(["status" => "success", "message" => "Password updated successfully"]);
    } else {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Failed to update password: " . $conn->error]);
    }

    $stmt->close();
    $conn->close();
}
ob_end_flush();
?>
