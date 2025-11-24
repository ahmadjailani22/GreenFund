<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    Illuminate\Http\Request::capture()
);

$pending = \App\Models\Donasi::first();
if (!$pending) {
    echo "No pending donations\n";
    exit;
}

echo "Testing approve for donation ID: " . $pending->id . "\n";
echo "Before:\n";
echo "  Pending: " . \App\Models\Donasi::count() . "\n";
echo "  Approved: " . \App\Models\DonasiDisetujui::count() . "\n";

try {
    $approvedDonation = \App\Models\DonasiDisetujui::create([
        'user_id' => $pending->user_id,
        'project_id' => $pending->project_id,
        'donor_name' => $pending->donor_name,
        'donor_email' => $pending->donor_email,
        'donor_phone' => $pending->donor_phone,
        'amount' => $pending->amount,
        'method' => $pending->method,
        'message' => $pending->message,
        'payment_proof' => $pending->payment_proof,
        'tree_type' => $pending->tree_type,
        'approved_at' => now(),
    ]);
    echo "Approved donation created with ID: " . $approvedDonation->id . "\n";

    \App\Models\Tree::create([
        'donation_id' => $pending->id,
        'tree_type' => $approvedDonation->tree_type,
        'lat' => 0,
        'lng' => 0,
        'image' => null,
        'status' => 'planted',
        'planted_by' => 'Admin',
    ]);
    echo "Tree created\n";

    \App\Models\Notification::create([
        'user_id' => $pending->user_id,
        'type' => 'donation_approved',
        'message' => 'Donasi Anda telah disetujui! Pohon akan segera ditanam.',
        'donation_id' => $approvedDonation->id,
    ]);
    echo "Notification created\n";

    $pending->delete();
    echo "Pending donation deleted\n";

    echo "\nAfter:\n";
    echo "  Pending: " . \App\Models\Donasi::count() . "\n";
    echo "  Approved: " . \App\Models\DonasiDisetujui::count() . "\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString() . "\n";
}
