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

    $stmt = $conn->prepare("SELECT score, observation_date as date FROM daily_progress WHERE parent_email = ? ORDER BY observation_date DESC LIMIT 7");
    
    if (!$stmt) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
        exit;
    }

    $stmt->bind_param("s", $parent_email);
    $stmt->execute();
    $result = $stmt->get_result();

    $history = [];
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }

    ob_clean();
    echo json_encode(["status" => "success", "data" => $history]);

    $stmt->close();
    $conn->close();
} else {
    ob_clean();
    echo json_encode(["status" => "error", "message" => "Invalid Request Method. Use GET."]);
}
ob_end_flush();
?>
