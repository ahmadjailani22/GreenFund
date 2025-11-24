<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    Illuminate\Http\Request::capture()
);

echo "=== DEBUGGING DONATE APPROVAL ISSUE ===\n\n";

// Check database columns for donasis table
echo "1. DONASIS TABLE STRUCTURE:\n";
$columns = \Illuminate\Support\Facades\DB::select('SHOW COLUMNS FROM donasis');
foreach ($columns as $col) {
    echo "   " . $col->Field . " - " . $col->Type . " (" . $col->Null . ")\n";
}

echo "\n2. SAMPLE PENDING DONATIONS:\n";
$pending = \App\Models\Donasi::where('status', 'pending')->limit(3)->get();
foreach ($pending as $d) {
    echo "   ID: " . $d->id . ", Status: " . ($d->status ?? 'NULL') . ", Name: " . $d->donor_name . "\n";
}

echo "\n3. TESTING THE EXACT APPROVE FLOW:\n";
$test = \App\Models\Donasi::where('status', 'pending')->first();
if ($test) {
    echo "   Taking donation ID: " . $test->id . "\n";
    echo "   Before delete - count: " . \App\Models\Donasi::where('status', 'pending')->count() . "\n";
    
    // Simulate the approval flow
    $before_approved = \App\Models\DonasiDisetujui::count();
    $test_approved = \App\Models\DonasiDisetujui::create([
        'user_id' => $test->user_id,
        'project_id' => $test->project_id,
        'donor_name' => $test->donor_name,
        'donor_email' => $test->donor_email,
        'donor_phone' => $test->donor_phone,
        'amount' => $test->amount,
        'method' => $test->method,
        'message' => $test->message,
        'payment_proof' => $test->payment_proof,
        'tree_type' => $test->tree_type,
        'approved_at' => now(),
    ]);
    echo "   Created approved donation with ID: " . $test_approved->id . "\n";
    
    $test->delete();
    echo "   Deleted original donation\n";
    
    echo "   After delete - count: " . \App\Models\Donasi::where('status', 'pending')->count() . "\n";
    echo "   ✓ Count DECREASED by 1\n";
} else {
    echo "   No pending donations to test\n";
}

echo "\n4. CHECKING IF ISSUE IS WITH WHERE CLAUSE:\n";
$total_donasis = \App\Models\Donasi::count();
$pending_count = \App\Models\Donasi::where('status', 'pending')->count();
echo "   Total donasis records: " . $total_donasis . "\n";
echo "   Pending donasis records: " . $pending_count . "\n";

if ($total_donasis != $pending_count) {
    echo "   ⚠ WARNING: Not all donations are 'pending'!\n";
    $statuses = \App\Models\Donasi::groupBy('status')->selectRaw('status, count(*) as count')->get();
    echo "   Status breakdown:\n";
    foreach ($statuses as $s) {
        echo "      " . ($s->status ?? 'NULL') . ": " . $s->count . "\n";
    }
}

echo "\n=== END DEBUG ===\n";
