<?php
// setup_database.php
header("Content-Type: text/plain");
require_once dirname(__DIR__) . '/config.php';
// For setup scripts, we keep display_errors on temporarily for the browser run
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "Starting database setup...\n";

// Disable foreign key checks to avoid issues during setup
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

// 1. Doctors Table
$table_doctors = "CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mobile VARCHAR(20),
    reg_number VARCHAR(50),
    specialization VARCHAR(100),
    experience INT,
    hospital VARCHAR(255),
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($table_doctors)) {
    echo "Table 'doctors' ready.\n";
} else {
    echo "Error creating 'doctors': " . $conn->error . "\n";
}

// 2. Parents Table
$table_parents = "CREATE TABLE IF NOT EXISTS parents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    mobile VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($table_parents)) {
    echo "Table 'parents' ready.\n";
} else {
    echo "Error creating 'parents': " . $conn->error . "\n";
}

// 3. Complaints Table
$table_complaints = "CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_email VARCHAR(100),
    patient_name VARCHAR(100) NOT NULL,
    patient_age INT,
    risk_level VARCHAR(20),
    problem_type VARCHAR(100),
    description TEXT,
    observation_date VARCHAR(20),
    score INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($table_complaints)) {
    echo "Table 'complaints' ready.\n";
} else {
    echo "Error creating 'complaints': " . $conn->error . "\n";
}

// 4. Screening Results Table
$table_screening = "CREATE TABLE IF NOT EXISTS screening_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(50) NOT NULL UNIQUE,
    parent_email VARCHAR(100) NOT NULL,
    q1 VARCHAR(10), q2 VARCHAR(10), q3 VARCHAR(10), q4 VARCHAR(10), q5 VARCHAR(10),
    q6 VARCHAR(10), q7 VARCHAR(10), q8 VARCHAR(10), q9 VARCHAR(10), q10 VARCHAR(10),
    total_score INT DEFAULT 0,
    risk_level VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($table_screening)) {
    echo "Table 'screening_results' ready.\n";
} else {
    echo "Error creating 'screening_results': " . $conn->error . "\n";
}

// 5. Patient Responses Table
$table_responses = "CREATE TABLE IF NOT EXISTS patient_responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    doctor_email VARCHAR(100),
    feedback TEXT,
    response_date VARCHAR(20),
    has_attachment BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($table_responses)) {
    echo "Table 'patient_responses' ready.\n";
} else {
    echo "Error creating 'patient_responses': " . $conn->error . "\n";
}

// 6. Daily Progress Table
$table_daily_progress = "CREATE TABLE IF NOT EXISTS daily_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_email VARCHAR(100) NOT NULL,
    score INT NOT NULL,
    observation_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_daily (parent_email, observation_date)
)";

if ($conn->query($table_daily_progress)) {
    echo "Table 'daily_progress' ready.\n";
} else {
    echo "Error creating 'daily_progress': " . $conn->error . "\n";
}

// 7. Password Resets Table
$table_password_resets = "CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(10) NOT NULL,
    role VARCHAR(20) NOT NULL,
    expiry DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($table_password_resets)) {
    echo "Table 'password_resets' ready.\n";
} else {
    echo "Error creating 'password_resets': " . $conn->error . "\n";
}

$conn->query("SET FOREIGN_KEY_CHECKS = 1");
$conn->close();

echo "\nDatabase setup complete! You can now use the app.";
?>
