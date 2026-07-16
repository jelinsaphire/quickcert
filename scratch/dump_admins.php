<?php
require_once __DIR__ . '/../config.php';
$db = getDB();
print_r($db->query('SELECT id, username, company_name, letterhead_image, company_logo FROM admins')->fetchAll());
?>
