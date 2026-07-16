<?php
// Migration: Add letterhead_image column
require_once __DIR__ . '/../config.php';
$db = getDB();
echo "=== Letterhead Feature Migration ===\n\n";
try {
    $db->exec("ALTER TABLE admins ADD COLUMN letterhead_image VARCHAR(500) DEFAULT NULL");
    echo "✅ Added letterhead_image column to admins table\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate column') !== false) {
        echo "ℹ️  letterhead_image column already exists\n";
    } else {
        echo "⚠️  " . $e->getMessage() . "\n";
    }
}
echo "\n✅ Letterhead migration complete!\n";
?>
