<?php
$lines = explode("\n", file_get_contents(__DIR__ . '/../index.php'));
$queries = ['sig', 'seal'];
foreach ($queries as $q) {
    echo "=== Matches for '$q' ===\n";
    foreach ($lines as $i => $line) {
        if (strpos(strtolower($line), $q) !== false) {
            echo ($i + 1) . ": " . trim($line) . "\n";
        }
    }
}
?>
