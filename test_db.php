<?php
require_once dirname(__DIR__) . '/config.php';
ob_start();

if ($conn->connect_error) {
    ob_clean();
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

// Get count of complaints
$result = $conn->query("SELECT COUNT(*) as count FROM complaints");
$row = $result->fetch_assoc();
$count = $row['count'];

// Get all complaints
$result2 = $conn->query("SELECT * FROM complaints ORDER BY id DESC LIMIT 10");
$complaints = [];
while ($row = $result2->fetch_assoc()) {
    $complaints[] = $row;
}

ob_clean();
echo json_encode([
    "status" => "success",
    "total_complaints" => $count,
    "recent_complaints" => $complaints
]);

$conn->close();
ob_end_flush();
?>
