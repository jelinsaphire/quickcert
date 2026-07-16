<?php
require 'd:/Sql/htdocs/companyapp/companyman/1/config.php';
$options = [
    'http' => [
        'method' => 'GET',
        'header' => "Content-Type: application/json\r\n"
    ]
];
$context = stream_context_create($options);
$result = file_get_contents('http://localhost:8000/api/handler.php?action=get_letters', false, $context);
echo $result;
?>
