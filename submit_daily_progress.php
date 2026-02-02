<?php
header('Content-Type: application/json');
ob_start();

// Enable internal error reporting for debugging if needed, 
// but don't output them to keep JSON valid
mysqli_report(MYSQLI_REPORT_OFF);

require_once dirname(__DIR__) . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $parent_email = $_POST['parent_email'] ?? '';
    $score = $_POST['score'] ?? '';
    $date = $_POST['date'] ?? date('Y-m-d');

    if (empty($parent_email) || $score === '') {
        echo json_encode(["status" => "error", "message" => "All fields (email, score) are required"]);
        exit;
    }

    // 1. Ensure table exists (Automatic Setup)
    $table_check = "CREATE TABLE IF NOT EXISTS daily_progress (
        id INT AUTO_INCREMENT PRIMARY KEY,
        parent_email VARCHAR(100) NOT NULL,
        score INT NOT NULL,
        observation_date DATE NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_daily (parent_email, observation_date)
    )";
    
    if (!$conn->query($table_check)) {
        echo json_encode(["status" => "error", "message" => "Database setup failed: " . $conn->error]);
        exit;
    }

    // 2. Insert or Update score
    $stmt = $conn->prepare("INSERT INTO daily_progress (parent_email, score, observation_date) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE score = VALUES(score)");
    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Prepare failed: " . $conn->error]);
        exit;
    }

    $stmt->bind_param("sis", $parent_email, $score, $date);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Progress saved successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Execution failed: " . $stmt->error]);
    }

    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
}

$conn->close();
ob_end_flush();
?>
