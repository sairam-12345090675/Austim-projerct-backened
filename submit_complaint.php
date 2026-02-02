<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect data
    // Assuming JSON body for this one might be cleaner for the app, but POST fields work too.
    // Let's stick to POST fields for simplicity with Retrofit @Field

    $doctor_email = $_POST['doctor_email'] ?? ''; 
    $patient_name = $_POST['patient_name'] ?? '';
    $patient_age = $_POST['patient_age'] ?? 0;
    $risk_level = $_POST['risk_level'] ?? 'Unknown';
    $problem_type = $_POST['problem_type'] ?? 'General';
    $description = $_POST['description'] ?? '';
    $observation_date = $_POST['observation_date'] ?? date('d/m/Y');
    $score = $_POST['score'] ?? 0;
    $attachment_info = $_POST['attachment_info'] ?? null;
    $patient_gender = $_POST['patient_gender'] ?? 'Not Specified';

    if (empty($patient_name)) {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Patient name is required"]);
        exit;
    }

    // Ensure columns exist (Auto-Fix)
    $conn->query("ALTER TABLE complaints ADD COLUMN IF NOT EXISTS attachment_info TEXT AFTER score");
    $conn->query("ALTER TABLE complaints ADD COLUMN IF NOT EXISTS patient_gender VARCHAR(20) AFTER patient_age");

    $stmt = $conn->prepare("INSERT INTO complaints (doctor_email, patient_name, patient_age, patient_gender, risk_level, problem_type, description, observation_date, score, attachment_info) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisssssis", $doctor_email, $patient_name, $patient_age, $patient_gender, $risk_level, $problem_type, $description, $observation_date, $score, $attachment_info);

    if ($stmt->execute()) {
        ob_clean();
        echo json_encode(["status" => "success", "message" => "Complaint submitted successfully"]);
    } else {
        ob_clean();
        echo json_encode(["status" => "error", "message" => "Submission failed: " . $stmt->error]);
    }

    $stmt->close();
    $conn->close();
} else {
    ob_clean();
    echo json_encode(["status" => "error", "message" => "Invalid Request Method. Use POST."]);
}
ob_end_flush();
?>
