<?php
header("Content-Type: application/json; charset=UTF-8");

// Disable error display for production/clean JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', dirname(__DIR__) . '/error.log');

ob_start(); // Start buffering

require_once dirname(__DIR__) . '/config.php';

// Log the raw input for debugging
$raw_input = file_get_contents("php://input");
$log_entry = date('Y-m-d H:i:s') . " - Input: " . $raw_input . "\n";
file_put_contents("debug_log.txt", $log_entry, FILE_APPEND);

error_log("Screening Submit Input: " . $raw_input);

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ob_clean();
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method Not Allowed"]);
    exit;
}

// Decode JSON input
$data = json_decode($raw_input, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    ob_clean();
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Invalid JSON format"]);
    exit;
}

// Extract fields
$session_id = $data['session_id'] ?? null;
$parent_email = $data['parent_email'] ?? null;
$answers = [];

// Validate required fields
if (empty($parent_email)) {
    ob_clean();
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Missing parent_email"]);
    exit;
}

// Generate session_id if missing
if (empty($session_id)) {
    $session_id = uniqid("screen_", true);
}

// Prepare answers array
for ($i = 1; $i <= 10; $i++) {
    $key = "q" . $i;
    $val = $data[$key] ?? "No"; // Default to "No" if missing
    // Normalize string
    $answers[$key] = ucfirst(strtolower(trim($val)));
}

// Determine Score and Risk Level
// Prefer values sent from client to ensure consistency
if (isset($data['score'])) {
    $total_score = intval($data['score']);
} else {
    // Fallback calculation (Note: Client logic prevails usually)
    $total_score = 0;
    foreach ($answers as $ans) {
        if ($ans === "Yes") $total_score++; // Simple fallback
    }
}

if (isset($data['risk_level'])) {
    $risk_level = $data['risk_level'];
} else {
    $risk_level = "Low";
    if ($total_score >= 6) $risk_level = "High";
    elseif ($total_score >= 3) $risk_level = "Moderate";
}

// Prepare SQL statement
$query = "INSERT INTO screening_results 
          (session_id, parent_email, q1, q2, q3, q4, q5, q6, q7, q8, q9, q10, total_score, risk_level) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
          ON DUPLICATE KEY UPDATE 
          q1=VALUES(q1), q2=VALUES(q2), q3=VALUES(q3), q4=VALUES(q4), q5=VALUES(q5), 
          q6=VALUES(q6), q7=VALUES(q7), q8=VALUES(q8), q9=VALUES(q9), q10=VALUES(q10), 
          total_score=VALUES(total_score), risk_level=VALUES(risk_level)";

$stmt = $conn->prepare($query);

if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    ob_clean();
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Database error"]);
    exit;
}

// Bind parameters
// s = string, i = integer
// 14 params: session_id (s), parent_email (s), q1-q10 (s*10), total_score (i), risk_level (s)
$types = "ss" . str_repeat("s", 10) . "is";

$stmt->bind_param($types, 
    $session_id, 
    $parent_email, 
    $answers['q1'], $answers['q2'], $answers['q3'], $answers['q4'], $answers['q5'], 
    $answers['q6'], $answers['q7'], $answers['q8'], $answers['q9'], $answers['q10'],
    $total_score,
    $risk_level
);

if ($stmt->execute()) {
    ob_clean();
    echo json_encode([
        "status" => "success", 
        "message" => "Screening results saved successfully",
        "data" => [
            "session_id" => $session_id,
            "total_score" => $total_score,
            "risk_level" => $risk_level
        ]
    ]);
} else {
    error_log("Execute failed: " . $stmt->error);
    ob_clean();
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Failed to save results: " . $stmt->error]);
}

$stmt->close();
$conn->close();
ob_end_flush();
?>
