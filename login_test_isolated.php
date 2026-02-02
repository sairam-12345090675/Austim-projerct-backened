<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id, full_name, password_hash FROM doctors WHERE email = ?");
    if (!$stmt) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "SQL Prepare Error: " . $conn->error]);
        exit;
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $full_name, $password_hash);
        $stmt->fetch();
        if (password_verify($password, $password_hash)) {
            ob_clean();
            echo json_encode(["status" => "success", "message" => "Isolated Login Work!", "user" => ["id" => $id, "full_name" => $full_name]]);
        } else {
            ob_clean();
            echo json_encode(["status" => "error", "message" => "Invalid password"]);
        }
    } else {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "User not found"]);
    }
    $stmt->close();
} else {
    ob_clean();
    echo json_encode(["status" => "error", "message" => "Use POST"]);
}
$conn->close();
ob_end_flush();
?>
