<?php
require 'd:/Sql/htdocs/companyapp/companyman/1/config.php';
$body = [
    'recipient_name' => 'Rijo',
    'position' => 'Software Developer',
    'department' => 'Development',
    'letter_type' => 'payslip',
    'issue_date' => date('Y-m-d'),
    'salary' => '30000',
    'ctc' => '360000',
    'duration' => '1 Month',
    'extra_notes' => '',
    'signatory' => 'ragupathi',
    'employee_id' => 'E123'
];
$json = json_encode($body);
$options = [
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json\r\n",
        'content' => $json,
        'ignore_errors' => true
    ]
];
$context = stream_context_create($options);
$result = file_get_contents('http://localhost:8000/api/handler.php?action=save_letter', false, $context);
echo $result;
?>
