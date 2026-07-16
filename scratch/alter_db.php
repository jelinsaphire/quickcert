<?php
$host = 'localhost';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=company_mgmt", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Modify letter_type to VARCHAR(100) to support new letter types
    $pdo->exec("ALTER TABLE letters MODIFY COLUMN letter_type VARCHAR(100) NOT NULL");
    echo "SUCCESS: letters.letter_type modified to VARCHAR(100)!\n";
} catch (PDOException $e) {
    echo "ERROR: Alter table failed: " . $e->getMessage() . "\n";
}
?>
