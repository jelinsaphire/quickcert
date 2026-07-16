<?php
chdir('api');
$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET['action'] = 'stats';
require 'handler.php';
