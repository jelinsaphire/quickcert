<?php
// Migration: Add company_logo column and create uploads directory
require_once __DIR__ . '/../config.php';

$db = getDB();

echo "=== Logo Feature Migration ===\n\n";

// Add company_logo column
try {
    $db->exec("ALTER TABLE admins ADD COLUMN company_logo VARCHAR(500) DEFAULT NULL");
    echo "✅ Added company_logo column to admins table\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column') !== false) {
        echo "ℹ️  company_logo column already exists\n";
    } else {
        echo "⚠️  " . $e->getMessage() . "\n";
    }
}

// Create uploads directory
$uploadsDir = __DIR__ . '/../uploads';
if (!is_dir($uploadsDir)) {
    mkdir($uploadsDir, 0755, true);
    echo "✅ Created uploads directory\n";
} else {
    echo "ℹ️  uploads directory already exists\n";
}

echo "\n✅ Logo feature migration complete!\n";
?>
