<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $reg_number = $_POST['reg_number'] ?? '';
    $specialization = $_POST['specialization'] ?? '';
    $experience = $_POST['experience'] ?? 0;
    $hospital = $_POST['hospital'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($full_name) || empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Full name, email, and password are required"]);
        exit;
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM doctors WHERE email = ?");
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "SQL Error (Check): " . $conn->error]);
        exit;
    }
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Email already registered"]);
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO doctors (full_name, email, mobile, reg_number, specialization, experience, hospital, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            echo json_encode(["status" => "error", "message" => "SQL Error (Insert): " . $conn->error]);
            exit;
        }
        $stmt->bind_param("sssssiss", $full_name, $email, $mobile, $reg_number, $specialization, $experience, $hospital, $password_hash);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Registration successful"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Registration failed: " . $stmt->error]);
        }
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Request Method. Use POST."]);
}
