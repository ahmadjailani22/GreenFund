<?php
$file = __DIR__ . '/storage/tree-species/f31l8A40llAHGLDHDAplTebwkpdEL46X7eqpWWCb.jpg';
echo "File path: " . $file . "\n";
echo "File exists: " . (file_exists($file) ? 'Yes' : 'No') . "\n";
echo "Is readable: " . (is_readable($file) ? 'Yes' : 'No') . "\n";
echo "File size: " . (file_exists($file) ? filesize($file) : 'N/A') . " bytes\n";

if (file_exists($file)) {
    header('Content-Type: image/jpeg');
    readfile($file);
}
