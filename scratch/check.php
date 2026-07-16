<?php
require_once __DIR__ . '/../config.php';
$db = getDB();
echo "=== columns in letters ===\n";
print_r($db->query('PRAGMA table_info(letters)')->fetchAll(PDO::FETCH_COLUMN, 1));
echo "\n=== columns in admins ===\n";
print_r($db->query('PRAGMA table_info(admins)')->fetchAll(PDO::FETCH_COLUMN, 1));
?>
