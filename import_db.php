<?php
$pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec("DROP DATABASE IF EXISTS company");
$sql = file_get_contents(__DIR__ . '/company_complete_final.sql');
$pdo->exec($sql);
echo "Database imported successfully.";
