<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $parent_email = $_GET['parent_email'] ?? '';

    if (empty($parent_email)) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Parent email is required"]);
        exit;
    }

    $stmt = $conn->prepare("SELECT session_id, created_at, q1, q2, q3, q4, q5, q6, q7, q8, q9, q10, total_score, risk_level FROM screening_results WHERE parent_email = ? ORDER BY created_at DESC");
    
    if (!$stmt) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
        exit;
    }

    $stmt->bind_param("s", $parent_email);
    $stmt->execute();
    $result = $stmt->get_result();

    $screenings = [];
    while ($row = $result->fetch_assoc()) {
        $screenings[] = $row;
    }

    ob_clean();
    echo json_encode(["status" => "success", "data" => $screenings]);

    $stmt->close();
    $conn->close();
} else {
    ob_clean();
    echo json_encode(["status" => "error", "message" => "Invalid Request Method. Use GET."]);
}
ob_end_flush();
?>
