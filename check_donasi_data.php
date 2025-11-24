<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    Illuminate\Http\Request::capture()
);

$donations = \App\Models\Donasi::select('id', 'user_id', 'donor_name', 'amount')->get();
echo "All pending donations:\n";
foreach ($donations as $d) {
    echo "ID: " . $d->id . ", user_id: " . ($d->user_id ?? 'NULL') . ", Name: " . $d->donor_name . ", Amount: " . $d->amount . "\n";
}
