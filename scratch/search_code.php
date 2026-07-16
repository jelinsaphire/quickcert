<?php
$content = file_get_contents(__DIR__ . '/../index.php');
$queries = ['signature', 'sig', 'stamp', 'seal', 'pdf', 'image', 'png', 'jpg', 'jpeg'];
foreach ($queries as $q) {
    $count = substr_count(strtolower($content), $q);
    echo "Keyword '$q': found $count times\n";
}
?>
