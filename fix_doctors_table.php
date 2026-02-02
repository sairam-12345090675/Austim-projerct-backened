<?php
// fix_doctors_table.php
header("Content-Type: text/plain");
require_once dirname(__DIR__) . '/config.php';
ob_start();

echo "Starting doctors table fix...\n";

$check_cols = $conn->query("SHOW COLUMNS FROM doctors");
$cols = [];
while($row = $check_cols->fetch_assoc()) {
    $cols[] = $row['Field'];
}

    'mobile' => "ALTER TABLE doctors ADD COLUMN mobile VARCHAR(20) AFTER email",
    'reg_number' => "ALTER TABLE doctors ADD COLUMN reg_number VARCHAR(50) AFTER mobile",
    'specialization' => "ALTER TABLE doctors ADD COLUMN specialization VARCHAR(100) AFTER reg_number",
    'experience' => "ALTER TABLE doctors ADD COLUMN experience INT AFTER specialization",
    'hospital' => "ALTER TABLE doctors ADD COLUMN hospital VARCHAR(255) AFTER experience"
];

foreach ($to_add as $col => $sql) {
    if (!in_array($col, $cols)) {
        if ($conn->query($sql)) {
            echo "Successfully added '$col' column.\n";
        } else {
            echo "Error adding '$col': " . $conn->error . "\n";
        }
    } else {
        echo "'$col' column already exists.\n";
    }
}

$conn->close();
echo "Fix complete.\n";
ob_end_flush();
?>
