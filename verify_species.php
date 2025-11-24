<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\TreeSpecies;

$species = TreeSpecies::all();
echo "Tree Species in database:\n";
foreach ($species as $s) {
    echo "\n- {$s->name} (Rp " . number_format($s->price, 0, ',', '.') . ")\n";
    echo "  Description: {$s->description}";
}
echo "\n\nTotal: " . $species->count() . " species\n";
