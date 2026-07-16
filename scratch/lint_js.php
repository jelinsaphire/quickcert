<?php
$c = file_get_contents('d:\Sql\htdocs\company app\index.php');
preg_match('/<script>(.*?)<\/script>/s', $c, $m);
file_put_contents('test.js', $m[1]);
system('node -c test.js 2>&1');
?>
