<?php
$pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '');
$pdo->exec("DROP DATABASE IF EXISTS company");
echo "Dropped";
