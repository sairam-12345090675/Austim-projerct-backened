<?php
header("Content-Type: text/plain");
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== AutismCare Server Diagnostic ===\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "\n";

echo "\n--- Checking Config File ---\n";
$config_path = dirname(__DIR__) . '/config.php';
if (file_exists($config_path)) {
    echo "config.php found at: $config_path\n";
    require_once $config_path;
} else {
    echo "ERROR: config.php NOT FOUND at $config_path\n";
    exit;
}

echo "\n--- Checking Database Connection ---\n";
if (isset($conn) && $conn instanceof mysqli) {
    if ($conn->connect_error) {
        echo "Database Connection FAILED: " . $conn->connect_error . "\n";
    } else {
        echo "Database Connection SUCCESSFUL!\n";
        echo "Database Name: $dbname\n";
        
        echo "\n--- Checking Tables ---\n";
        $required_tables = ['doctors', 'parents', 'complaints', 'screening_results', 'daily_progress'];
        foreach ($required_tables as $table) {
            $result = $conn->query("SHOW TABLES LIKE '$table'");
            if ($result->num_rows > 0) {
                echo "Table '$table': EXISTS\n";
                if ($table === 'doctors') {
                    $cols = $conn->query("SHOW COLUMNS FROM doctors");
                    $fields = [];
                    while($row = $cols->fetch_assoc()) $fields[] = $row['Field'];
                    echo "  Columns: " . implode(", ", $fields) . "\n";
                }
            } else {
                echo "Table '$table': MISSING\n";
            }
        }
    }
} else {
    echo "ERROR: \$conn is not defined or not a mysqli object.\n";
}

echo "\n--- Diagnostic Complete ---\n";
?>
