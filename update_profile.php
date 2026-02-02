<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    $mobile = $_POST['mobile'] ?? '';
    $reg_number = $_POST['reg_number'] ?? '';
    $specialization = $_POST['specialization'] ?? '';
    $experience = $_POST['experience'] ?? 0;
    $hospital = $_POST['hospital'] ?? '';

    if (empty($email) || empty($full_name)) {
        echo json_encode(["status" => "error", "message" => "Email and Full Name are required"]);
        exit;
    }

    // Update doctor details except email and password
    $stmt = $conn->prepare("UPDATE doctors SET full_name = ?, mobile = ?, reg_number = ?, specialization = ?, experience = ?, hospital = ? WHERE email = ?");
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "SQL Error (Update): " . $conn->error]);
        exit;
    }
    $stmt->bind_param("ssssiss", $full_name, $mobile, $reg_number, $specialization, $experience, $hospital, $email);

    if ($stmt->execute()) {
        if ($stmt->affected_rows >= 0) { // >= 0 because if no data changed, affected_rows is 0 but it's not an error
             echo json_encode(["status" => "success", "message" => "Profile updated successfully"]);
        } else {
             echo json_encode(["status" => "error", "message" => "No changes made or user not found"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Update failed: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Request Method. Use POST."]);
}
ob_end_flush();
?>
