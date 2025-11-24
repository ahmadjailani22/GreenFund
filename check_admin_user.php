<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    Illuminate\Http\Request::capture()
);

echo "=== CHECKING ADMIN USER ===\n\n";

$admin = \App\Models\User::where('email', 'april23042005@gmail.com')->first();
if ($admin) {
    echo "Admin found:\n";
    echo "  ID: " . $admin->id . "\n";
    echo "  Email: " . $admin->email . "\n";
    echo "  Username: " . $admin->username . "\n";
    echo "  Role: " . ($admin->role ?? 'NO ROLE!') . "\n";
    echo "\n";
} else {
    echo "Admin user not found!\n";
}

echo "=== ALL USERS ===\n\n";
$users = \App\Models\User::select('id', 'email', 'username', 'role')->get();
foreach ($users as $user) {
    echo "ID: " . $user->id . ", Email: " . $user->email . ", Username: " . $user->username . ", Role: " . ($user->role ?? 'NULL') . "\n";
}
