<?php
require 'config.php';
$db = getDB();
echo "ROLES:\n";
print_r($db->query('SELECT * FROM roles')->fetchAll());
echo "\nCERTIFICATES:\n";
print_r($db->query('SELECT id, recipient_name, position, role_id FROM certificates LIMIT 5')->fetchAll());
