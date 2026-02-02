<?php
// Silent fix for broken get_complaints.php
$target = dirname(__DIR__) . '/get_complaints.php';
$code = <<<'CODE'
<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $date_filter = $_GET['date'] ?? null;
    $doctor_email = $_GET['doctor_email'] ?? null;

    $sql = "SELECT * FROM complaints WHERE 1=1";
    $types = "";
    $params = [];

    if ($date_filter) {
        $sql .= " AND observation_date = ?";
        $types .= "s";
        $params[] = $date_filter;
    }

    if ($doctor_email) {
        $sql .= " AND (doctor_email = ? OR doctor_email IS NULL OR doctor_email = '')";
        $types .= "s";
        $params[] = $doctor_email;
    }

    $sql .= " ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "SQL Prepare Error: " . $conn->error]);
        exit;
    }

    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $complaints = [];
    while ($row = $result->fetch_assoc()) {
        $complaints[] = $row;
    }

    ob_clean();
    echo json_encode(["status" => "success", "data" => $complaints]);

    $stmt->close();
    $conn->close();
} else {
    ob_clean();
    echo json_encode(["status" => "error", "message" => "Invalid Request Method. Use GET."]);
}
ob_end_flush();
?>
CODE;

if (file_put_contents($target, $code)) {
    echo "SUCCESS: get_complaints.php fixed.";
} else {
    echo "ERROR: Failed to write to " . $target;
}
?>
