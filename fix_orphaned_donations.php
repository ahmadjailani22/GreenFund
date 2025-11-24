<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    Illuminate\Http\Request::capture()
);

echo "=== FIXING ORPHANED DONATIONS ===\n\n";

echo "Before cleanup:\n";
$before = [
    'pending' => \App\Models\Donasi::where('status', 'pending')->count(),
    'approved' => \App\Models\Donasi::where('status', 'approved')->count(),
    'rejected' => \App\Models\Donasi::where('status', 'rejected')->count(),
    'donasi_disetujui' => \App\Models\DonasiDisetujui::count(),
    'donasi_ditolak' => \App\Models\DonasiDitolak::count(),
];

foreach ($before as $key => $count) {
    echo "  " . $key . ": " . $count . "\n";
}

echo "\nMoving orphaned approved records to donasi_disetujui...\n";
$orphaned_approved = \App\Models\Donasi::where('status', 'approved')->get();
foreach ($orphaned_approved as $donation) {
    // Check if it already exists in donasi_disetujui to avoid duplicates
    $exists = \App\Models\DonasiDisetujui::where('donor_name', $donation->donor_name)
        ->where('amount', $donation->amount)
        ->where('donor_phone', $donation->donor_phone)
        ->whereNull('approved_at')
        ->first();
    
    if (!$exists) {
        \App\Models\DonasiDisetujui::create([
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
        echo "  ✓ Moved donation ID " . $donation->id . " (" . $donation->donor_name . " - " . $donation->amount . ")\n";
    }
    $donation->delete();
}

echo "\nMoving orphaned rejected records to donasi_ditolak...\n";
$orphaned_rejected = \App\Models\Donasi::where('status', 'rejected')->get();
foreach ($orphaned_rejected as $donation) {
    // Check if it already exists in donasi_ditolak to avoid duplicates
    $exists = \App\Models\DonasiDitolak::where('donor_name', $donation->donor_name)
        ->where('amount', $donation->amount)
        ->where('donor_phone', $donation->donor_phone)
        ->first();
    
    if (!$exists) {
        \App\Models\DonasiDitolak::create([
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
            'rejected_at' => now(),
        ]);
        echo "  ✓ Moved donation ID " . $donation->id . " (" . $donation->donor_name . " - " . $donation->amount . ")\n";
    }
    $donation->delete();
}

echo "\nAfter cleanup:\n";
$after = [
    'pending' => \App\Models\Donasi::where('status', 'pending')->count(),
    'approved' => \App\Models\Donasi::where('status', 'approved')->count(),
    'rejected' => \App\Models\Donasi::where('status', 'rejected')->count(),
    'donasi_disetujui' => \App\Models\DonasiDisetujui::count(),
    'donasi_ditolak' => \App\Models\DonasiDitolak::count(),
];

foreach ($after as $key => $count) {
    echo "  " . $key . ": " . $count . "\n";
}

echo "\n✓ Cleanup complete! Now when you click 'Setuju', the pending count will decrease.\n";
echo "=== END FIX ===\n";
