<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

// Define the upload directory
$uploadDir = __DIR__ . '/uploads/';

// Create the directory if it doesn't exist
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $fileName = time() . '_' . basename($file['name']);
    $targetFilePath = $uploadDir . $fileName;

    // Check if the file is valid
    if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
        // Construct the file URL (Update with your server IP if needed)
        $fileUrl = "uploads/" . $fileName;
        echo json_encode([
            "status" => "success",
            "message" => "File uploaded successfully",
            "file_url" => $fileUrl
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Failed to move uploaded file."
        ]);
    }
    echo json_encode([
        "status" => "error",
        "message" => "No file received or invalid request method."
    ]);
}
ob_end_flush();
?>
