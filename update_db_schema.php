<?php
// update_db_schema.php
header("Content-Type: text/plain");
require_once dirname(__DIR__) . '/config.php';

echo "Starting database schema update...\n";
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Adds a column to a table if it doesn't already exist.
 */
function addColumn($conn, $table, $column, $definition) {
    // Check if table exists
    $table_check = $conn->query("SHOW TABLES LIKE '$table'");
    if ($table_check->num_rows == 0) {
        echo "Table '$table' does not exist! Skipping columns for this table.\n";
        return;
    }

    // Check if column exists
    $result = $conn->query("SHOW COLUMNS FROM $table LIKE '$column'");
    if ($result->num_rows == 0) {
        if ($conn->query("ALTER TABLE $table ADD COLUMN $column $definition")) {
            echo "Successfully added '$column' to '$table'.\n";
        } else {
            echo "Error adding '$column' to '$table': " . $conn->error . "\n";
        }
    } else {
        echo "Column '$column' already exists in '$table'.\n";
    }
}

// 1. Doctors Table Fixes
echo "\nChecking 'doctors' table...\n";
addColumn($conn, 'doctors', 'mobile', 'VARCHAR(20) AFTER email');
addColumn($conn, 'doctors', 'reg_number', 'VARCHAR(50) AFTER mobile');
addColumn($conn, 'doctors', 'experience', 'INT DEFAULT 0 AFTER specialization');
addColumn($conn, 'doctors', 'hospital', 'VARCHAR(255) AFTER experience');

// 2. Parents Table Fixes
echo "\nChecking 'parents' table...\n";
addColumn($conn, 'parents', 'mobile', 'VARCHAR(20) AFTER email');

// 3. Screening Results Table Fixes
echo "\nChecking 'screening_results' table...\n";
addColumn($conn, 'screening_results', 'session_id', 'VARCHAR(50) NOT NULL AFTER id');

// Check for unique index on session_id
$indices = $conn->query("SHOW INDEX FROM screening_results WHERE Column_name = 'session_id' AND Non_unique = 0");
if ($indices && $indices->num_rows == 0) {
    if ($conn->query("ALTER TABLE screening_results ADD UNIQUE (session_id)")) {
        echo "Successfully added UNIQUE index on 'session_id'.\n";
    }
}

addColumn($conn, 'screening_results', 'total_score', 'INT DEFAULT 0 AFTER q10');
addColumn($conn, 'screening_results', 'risk_level', 'VARCHAR(20) DEFAULT NULL AFTER total_score');

// 4. Complaints Table Fixes
echo "\nChecking 'complaints' table...\n";
addColumn($conn, 'complaints', 'patient_gender', 'VARCHAR(20) AFTER patient_age');
addColumn($conn, 'complaints', 'attachment_info', 'TEXT AFTER score');

// 5. Create Missing Tables
echo "\nEnsuring additional tables exist...\n";

// Screening Answers (for individual saves)
$conn->query("CREATE TABLE IF NOT EXISTS screening_answers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(50) NOT NULL,
    parent_email VARCHAR(100) NOT NULL,
    question_index INT NOT NULL,
    answer_value INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_answer (session_id, parent_email, question_index)
)");

// Password Resets
$conn->query("CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(10) NOT NULL,
    role VARCHAR(20) NOT NULL,
    expiry DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_reset (email, role)
)");

$conn->close();
echo "\nSchema update complete.\n";
?>
