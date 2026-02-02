<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start(); // Start buffering to catch any unexpected output

try {
    require_once dirname(__DIR__) . '/config.php';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            echo json_encode(["status" => "error", "message" => "Missing credentials"]);
            exit;
        }

        if (!$conn) {
            echo json_encode(["status" => "error", "message" => "Database connection lost"]);
            exit;
        }

        $stmt = $conn->prepare("SELECT id, full_name, specialization, email, mobile, reg_number, experience, hospital, password_hash FROM doctors WHERE email = ?");
        if (!$stmt) {
            echo json_encode(["status" => "error", "message" => "SQL Prepare Error: " . $conn->error]);
            exit;
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $full_name, $specialization, $email, $mobile, $reg_number, $experience, $hospital, $password_hash);
            $stmt->fetch();

            if (password_verify($password, $password_hash)) {
                echo json_encode([
                    "status" => "success",
                    "message" => "Login successful",
                    "user" => [
                        "id" => $id,
                        "full_name" => $full_name,
                        "email" => $email,
                        "mobile" => $mobile,
                        "reg_number" => $reg_number,
                        "specialization" => $specialization,
                        "experience" => $experience,
                        "hospital" => $hospital
                    ]
                ]);
            } else {
                echo json_encode(["status" => "error", "message" => "Invalid password"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "User not found"]);
        }

        $stmt->close();
        $conn->close();
    } else {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Invalid Request Method. Use POST."]);
    }
} catch (Exception $e) {
    ob_clean();
    echo json_encode(["status" => "error", "message" => "Fatal PHP Error: " . $e->getMessage()]);
} catch (Error $e) {
    ob_clean();
    echo json_encode(["status" => "error", "message" => "Fatal PHP Error (Type Error/Syntax): " . $e->getMessage()]);
}
ob_end_flush();
