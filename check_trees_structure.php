<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    Illuminate\Http\Request::capture()
);

echo "=== CHECKING TREES TABLE STRUCTURE ===\n\n";

$columns = \Illuminate\Support\Facades\DB::select('SHOW COLUMNS FROM trees');
echo "Columns in trees table:\n";
foreach ($columns as $col) {
    echo "  - " . $col->Field . " (" . $col->Type . ")\n";
}

echo "\n=== CHECKING MIGRATIONS STATUS ===\n";
echo "Checking if tree_type migration was run...\n";

// Show the actual database content
echo "\nSample tree record:\n";
$tree = \App\Models\Tree::first();
if ($tree) {
    echo "Tree ID: " . $tree->id . "\n";
    foreach ($tree->toArray() as $key => $value) {
        echo "  " . $key . ": " . ($value ?? 'NULL') . "\n";
    }
}
