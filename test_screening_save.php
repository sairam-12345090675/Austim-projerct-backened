<?php
// Test script to verify screening save functionality
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

// Test 1: Check database connection
echo json_encode([
    "test" => "Database Connection",
    "status" => $conn ? "success" : "failed",
    "database" => "autism_app"
]) . "\n\n";

// Test 2: Check if screening_results table exists
$result = $conn->query("SHOW TABLES LIKE 'screening_results'");
echo json_encode([
    "test" => "Table Exists",
    "status" => ($result && $result->num_rows > 0) ? "success" : "failed",
    "table" => "screening_results"
]) . "\n\n";

// Test 3: Check table structure
$result = $conn->query("DESCRIBE screening_results");
if ($result) {
    $columns = [];
    while ($row = $result->fetch_assoc()) {
        $columns[] = $row['Field'];
    }
    echo json_encode([
        "test" => "Table Structure",
        "status" => "success",
        "columns" => $columns
    ]) . "\n\n";
}

// Test 4: Try inserting a test record
$test_session_id = "TEST_" . time();
$test_email = "test@example.com";
$test_answer = "Yes";

$query = "INSERT INTO screening_results (session_id, parent_email, q1) 
          VALUES (?, ?, ?) 
          ON DUPLICATE KEY UPDATE q1 = VALUES(q1)";

$stmt = $conn->prepare($query);
if ($stmt) {
    $stmt->bind_param("sss", $test_session_id, $test_email, $test_answer);
    $insert_result = $stmt->execute();
    
    echo json_encode([
        "test" => "Insert Test Record",
        "status" => $insert_result ? "success" : "failed",
        "error" => $stmt->error,
        "session_id" => $test_session_id
    ]) . "\n\n";
    
    $stmt->close();
    
    // Test 5: Verify the record was inserted
    $verify_stmt = $conn->prepare("SELECT * FROM screening_results WHERE session_id = ?");
    $verify_stmt->bind_param("s", $test_session_id);
    $verify_stmt->execute();
    $verify_result = $verify_stmt->get_result();
    
    if ($verify_result && $verify_result->num_rows > 0) {
        $row = $verify_result->fetch_assoc();
        echo json_encode([
            "test" => "Verify Inserted Record",
            "status" => "success",
            "data" => $row
        ]) . "\n\n";
    } else {
        echo json_encode([
            "test" => "Verify Inserted Record",
            "status" => "failed",
            "message" => "Record not found after insert"
        ]) . "\n\n";
    }
    
    $verify_stmt->close();
    
    // Clean up test record
    $conn->query("DELETE FROM screening_results WHERE session_id = '$test_session_id'");
} else {
    echo json_encode([
        "test" => "Insert Test Record",
        "status" => "failed",
        "error" => $conn->error
    ]) . "\n\n";
}

$conn->close();

$output = ob_get_contents();
ob_clean();
// We actually want a mix of text and JSON for this test script, but let's keep it safe.
echo $output;
ob_end_flush();
?>
