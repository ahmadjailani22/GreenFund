<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Donasi;
use App\Models\TreeSpecies;

$treeTypes = Donasi::distinct()->whereNotNull('tree_type')->pluck('tree_type')->toArray();
echo "Existing tree types in donations:\n";
var_dump($treeTypes);

$existingSpecies = TreeSpecies::pluck('name')->toArray();
echo "\nExisting tree species in database:\n";
var_dump($existingSpecies);

$toAdd = array_diff($treeTypes, $existingSpecies);
echo "\nTree types to add:\n";
var_dump($toAdd);
