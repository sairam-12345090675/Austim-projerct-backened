<?php
header("Content-Type: application/json");
require_once dirname(__DIR__) . '/config.php';
ob_start();

$tables = [];
$result = $conn->query("SHOW TABLES");
if ($result) {
    while ($row = $result->fetch_row()) {
        $table_name = $row[0];
        $columns = [];
        $col_result = $conn->query("SHOW COLUMNS FROM $table_name");
        if ($col_result) {
            while ($col_row = $col_result->fetch_assoc()) {
                $columns[] = $col_row;
            }
        }
        $tables[$table_name] = $columns;
    }
}

echo json_encode([
    "status" => "success",
    "database" => $dbname,
    "tables" => $tables
], JSON_PRETTY_PRINT);

$conn->close();
ob_end_flush();
?>
