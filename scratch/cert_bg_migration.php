<?php
// Migration: Add certificate background columns and institution field
require_once __DIR__ . '/../config.php';
$db = getDB();

// Add cert_bg_intern column
try {
    $db->exec("ALTER TABLE admins ADD COLUMN cert_bg_intern VARCHAR(500) DEFAULT NULL");
    echo "✅ Added cert_bg_intern column to admins table\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate') !== false || strpos($e->getMessage(), 'already') !== false)
        echo "ℹ️  cert_bg_intern column already exists\n";
    else echo "❌ Error: " . $e->getMessage() . "\n";
}

// Add cert_bg_employee column
try {
    $db->exec("ALTER TABLE admins ADD COLUMN cert_bg_employee VARCHAR(500) DEFAULT NULL");
    echo "✅ Added cert_bg_employee column to admins table\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate') !== false || strpos($e->getMessage(), 'already') !== false)
        echo "ℹ️  cert_bg_employee column already exists\n";
    else echo "❌ Error: " . $e->getMessage() . "\n";
}

// Add cert_bg_iv column
try {
    $db->exec("ALTER TABLE admins ADD COLUMN cert_bg_iv VARCHAR(500) DEFAULT NULL");
    echo "✅ Added cert_bg_iv column to admins table\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate') !== false || strpos($e->getMessage(), 'already') !== false)
        echo "ℹ️  cert_bg_iv column already exists\n";
    else echo "❌ Error: " . $e->getMessage() . "\n";
}

// Add letterhead_image column (may already exist)
try {
    $db->exec("ALTER TABLE admins ADD COLUMN letterhead_image VARCHAR(500) DEFAULT NULL");
    echo "✅ Added letterhead_image column to admins table\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate') !== false || strpos($e->getMessage(), 'already') !== false)
        echo "ℹ️  letterhead_image column already exists\n";
    else echo "❌ Error: " . $e->getMessage() . "\n";
}

// Add institution column to certificates
try {
    $db->exec("ALTER TABLE certificates ADD COLUMN institution VARCHAR(255) DEFAULT NULL");
    echo "✅ Added institution column to certificates table\n";
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'Duplicate') !== false || strpos($e->getMessage(), 'already') !== false)
        echo "ℹ️  institution column already exists\n";
    else echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n🎉 Migration complete!\n";
?>
