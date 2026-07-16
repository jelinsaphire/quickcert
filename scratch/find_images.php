<?php
function find_images($dir) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($it as $file) {
        if ($file->isFile()) {
            $ext = strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION));
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp'])) {
                echo $file->getPathname() . " (" . $file->getSize() . " bytes)\n";
            }
        }
    }
}
find_images(__DIR__ . '/../');
?>
