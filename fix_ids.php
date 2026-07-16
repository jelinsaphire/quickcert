<?php
require 'config.php';
$db = getDB();

$certs = $db->query("SELECT rowid, * FROM certificates WHERE id IS NULL OR id = ''")->fetchAll();
$updateStmt = $db->prepare("UPDATE certificates SET id = ? WHERE rowid = ?");

$count = 0;
foreach ($certs as $c) {
    $newId = bin2hex(random_bytes(16));
    $updateStmt->execute([$newId, $c['rowid']]);
    $count++;
}
echo "Fixed $count certificates.";
