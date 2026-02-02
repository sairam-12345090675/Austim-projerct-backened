<?php
header("Content-Type: text/plain");
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== AutismCare Remote API Patcher ===\n";

$files_to_fix = [
    'get_complaints.php' => function($content) {
        // Fix the $stmt usage before initialization
        if (strpos($content, 'if (!$stmt) {') !== false && strpos($content, '$stmt = $conn->prepare') === false) {
             $content = str_replace(
                'if (!$stmt) {',
                '$stmt = $conn->prepare($sql);' . "\n" . '    if (!$stmt) {',
                $content
            );
            // Also enable the doctor email filter if it's commented out
            $content = str_replace(
                "// if (\$doctor_email) {\n    //     \$sql .= \" AND doctor_email = ?\";\n    //     \$types .= \"s\";\n    //     \$params[] = \$doctor_email;\n    // }",
                "if (\$doctor_email) {\n        \$sql .= \" AND (doctor_email = ? OR doctor_email IS NULL OR doctor_email = '')\";\n        \$types .= \"s\";\n        \$params[] = \$doctor_email;\n    }",
                $content
            );
            return $content;
        }
        return $content;
    },
    'login.php' => function($content) {
        // Ensure display_errors is 1
        return str_replace("ini_set('display_errors', 0);", "ini_set('display_errors', 1);", $content);
    },
    'config.php' => function($content) {
        // Ensure display_errors is 1
        return str_replace("ini_set('display_errors', 0);", "ini_set('display_errors', 1);", $content);
    }
];

foreach ($files_to_fix as $filename => $fixer) {
    $path = __DIR__ . '/' . $filename;
    // Check one level up (from uploads/ to api/)
    if (!file_exists($path)) {
        $path = dirname(__DIR__) . '/' . $filename;
    }
    // Check two levels up (for config.php from uploads/ to root)
    if ($filename === 'config.php' && !file_exists($path)) {
        $path = dirname(dirname(__DIR__)) . '/' . $filename;
    }

    if (file_exists($path)) {
        echo "Patching $filename...\n";
        $content = file_get_contents($path);
        $new_content = $fixer($content);
        if ($new_content !== $content) {
            if (file_put_contents($path, $new_content)) {
                echo "SUCCESS: $filename patched.\n";
            } else {
                echo "ERROR: Failed to write to $filename. Check permissions.\n";
            }
        } else {
            echo "SKIP: $filename already patched or no changes needed.\n";
        }
    } else {
        echo "ERROR: $filename not found at $path\n";
    }
}

echo "\nPatching complete. Please try the doctor dashboard again.\n";
?>
