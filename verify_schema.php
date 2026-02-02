<?php
// verify_schema.php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

$result = $conn->query("SHOW COLUMNS FROM screening_results");
$cols = [];
while($row = $result->fetch_assoc()) {
    $cols[] = $row['Field'];
}

echo json_encode([
    "status" => "success",
    "columns" => $cols,
    "has_total_score" => in_array('total_score', $cols),
    "has_risk_level" => in_array('risk_level', $cols)
]);
ob_end_flush();
?>
