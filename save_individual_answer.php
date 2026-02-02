<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $session_id = $_POST['session_id'] ?? '';
    $parent_email = $_POST['parent_email'] ?? '';
    $question_index = $_POST['question_index'] ?? 0;
    $answer_value = $_POST['answer_value'] ?? 0; // 0 for Yes, 2 for No

    if (empty($session_id) || empty($parent_email)) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Session ID and Parent Email are required"]);
        exit;
    }

    // Ensure table exists
    $conn->query("CREATE TABLE IF NOT EXISTS screening_answers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        session_id VARCHAR(50) NOT NULL,
        parent_email VARCHAR(100) NOT NULL,
        question_index INT NOT NULL,
        answer_value INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_answer (session_id, parent_email, question_index)
    )");

    $stmt = $conn->prepare("INSERT INTO screening_answers (session_id, parent_email, question_index, answer_value) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE answer_value = VALUES(answer_value)");
    
    if (!$stmt) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
        exit;
    }

    $stmt->bind_param("ssii", $session_id, $parent_email, $question_index, $answer_value);
    
    if ($stmt->execute()) {
        ob_clean();
        echo json_encode(["status" => "success", "message" => "Answer saved successfully"]);
    } else {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Failed to save answer: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    ob_clean();
    echo json_encode(["status" => "error", "message" => "Invalid Request Method. Use POST."]);
}
ob_end_flush();
?>
