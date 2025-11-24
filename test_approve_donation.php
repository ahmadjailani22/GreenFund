<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    Illuminate\Http\Request::capture()
);

echo "=== BEFORE APPROVAL ===\n";
echo "Pending: " . \App\Models\Donasi::where('status', 'pending')->count() . "\n";
echo "Approved: " . \App\Models\DonasiDisetujui::count() . "\n";
echo "Rejected: " . \App\Models\DonasiDitolak::count() . "\n\n";

$donation = \App\Models\Donasi::where('status', 'pending')->first();
if (!$donation) {
    echo "No pending donations found!\n";
    exit;
}

echo "Testing approve for donation ID: " . $donation->id . "\n";
echo "Donation data:\n";
echo "  Donor: " . $donation->donor_name . "\n";
echo "  Amount: " . $donation->amount . "\n";
echo "  Tree Type: " . $donation->tree_type . "\n";
echo "  User ID: " . ($donation->user_id ?? 'NULL') . "\n\n";

try {
    // Try to approve the donation
    $approvedDonation = \App\Models\DonasiDisetujui::create([
        'user_id' => $donation->user_id,
        'project_id' => $donation->project_id,
        'donor_name' => $donation->donor_name,
        'donor_email' => $donation->donor_email,
        'donor_phone' => $donation->donor_phone,
        'amount' => $donation->amount,
        'method' => $donation->method,
        'message' => $donation->message,
        'payment_proof' => $donation->payment_proof,
        'tree_type' => $donation->tree_type,
        'approved_at' => now(),
    ]);
    echo "✓ Approved donation created with ID: " . $approvedDonation->id . "\n";

    // Try to create tree
    $tree = \App\Models\Tree::create([
        'donation_id' => $donation->id,
        'tree_type' => $approvedDonation->tree_type,
        'lat' => 0,
        'lng' => 0,
        'image' => null,
        'status' => 'planted',
        'planted_by' => 1, // Admin user ID
        'project_id' => 0,
    ]);
    echo "✓ Tree created with ID: " . $tree->id . "\n";

    // Create notification
    \App\Models\Notification::create([
        'user_id' => $donation->user_id ?? 1,
        'type' => 'donation_approved',
        'message' => 'Donasi Anda telah disetujui! Pohon akan segera ditanam.',
        'donation_id' => $approvedDonation->id,
    ]);
    echo "✓ Notification created\n";

    // Delete the original donation
    $donation->delete();
    echo "✓ Original pending donation deleted\n";

    echo "\n=== AFTER APPROVAL ===\n";
    echo "Pending: " . \App\Models\Donasi::where('status', 'pending')->count() . "\n";
    echo "Approved: " . \App\Models\DonasiDisetujui::count() . "\n";
    echo "Rejected: " . \App\Models\DonasiDitolak::count() . "\n";
    echo "\n✓✓✓ APPROVAL SUCCESSFUL ✓✓✓\n";

} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    echo "\nStack trace:\n";
    echo $e->getTraceAsString() . "\n";
}
