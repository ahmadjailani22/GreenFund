<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "Testing TreeSpecies image data:\n";
$species = \App\Models\TreeSpecies::all();
foreach ($species as $s) {
    echo "ID: {$s->id}, Name: {$s->name}, Image: {$s->image}\n";
}
