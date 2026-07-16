<?php
require 'd:/Sql/htdocs/companyapp/companyman/1/config.php';
$db = getDB();
$stmt = $db->query('SELECT id, department_name, department_code FROM departments');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
header('Content-Type: application/json');
echo json_encode($rows, JSON_PRETTY_PRINT);
?>
