<?php
$_SERVER['REQUEST_METHOD'] = 'POST';
$_GET['action'] = 'save_certificate';
$body = [
    'cert_type' => 'intern',
    'recipient_name' => 'test name',
    'position' => 'test role',
    'role_id' => '123',
    'issue_date' => '2026-06-04'
];
file_put_contents('php://input', json_encode($body));
chdir('api');
require 'handler.php';
