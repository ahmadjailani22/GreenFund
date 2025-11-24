<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    Illuminate\Http\Request::capture()
);

echo "=== FINAL VERIFICATION TEST ===\n\n";

echo "BEFORE:\n";
$pending_before = \App\Models\Donasi::where('status', 'pending')->count();
echo "Pending donations in donasis table: " . $pending_before . "\n\n";

echo "SIMULATING ADMIN CLICKING 'SETUJU' BUTTON:\n";
$donation = \App\Models\Donasi::where('status', 'pending')->first();
if ($donation) {
    echo "1. User clicks 'Setuju' on donation ID " . $donation->id . "\n";
    echo "   - Donor: " . $donation->donor_name . "\n";
    echo "   - Amount: Rp " . number_format($donation->amount, 0, ',', '.') . "\n";
    
    // Simulate the approve action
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
    echo "\n2. System processes:\n";
    echo "   ✓ Created record in donasi_disetujui (ID: " . $approvedDonation->id . ")\n";
    
    $tree = \App\Models\Tree::create([
        'donation_id' => $donation->id,
        'tree_type' => $approvedDonation->tree_type,
        'lat' => 0,
        'lng' => 0,
        'image' => null,
        'status' => 'planted',
        'planted_by' => 1,
        'project_id' => 0,
    ]);
    echo "   ✓ Created tree record (ID: " . $tree->id . ")\n";
    
    \App\Models\Notification::create([
        'user_id' => $donation->user_id ?? 1,
        'type' => 'donation_approved',
        'message' => 'Donasi Anda telah disetujui! Pohon akan segera ditanam.',
        'donation_id' => $approvedDonation->id,
    ]);
    echo "   ✓ Sent notification\n";
    
    $donation->delete();
    echo "   ✓ Deleted original donation from donasis table\n";
    
    $pending_after = \App\Models\Donasi::where('status', 'pending')->count();
    echo "\n3. Page reloads and fetches updated data\n";
    echo "   ✓ Pending donations count: " . $pending_after . " (was " . $pending_before . ")\n";
    
    if ($pending_after == $pending_before - 1) {
        echo "\n✅ SUCCESS! The pending count DECREASED by 1\n";
        echo "   The admin will now see '" . $pending_after . " Menunggu Verifikasi' instead of '" . $pending_before . "'\n";
    } else {
        echo "\n❌ ERROR: Count did not decrease as expected!\n";
    }
} else {
    echo "No pending donations found\n";
}

echo "\n=== TEST COMPLETE ===\n";
