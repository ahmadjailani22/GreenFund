<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    Illuminate\Http\Request::capture()
);

echo "=== CHECKING APPROVED/REJECTED TABLES ===\n\n";

echo "1. DONASIS TABLE - ALL RECORDS:\n";
$donasis = \App\Models\Donasi::groupBy('status')->selectRaw('status, count(*) as count')->get();
foreach ($donasis as $d) {
    echo "   Status '" . ($d->status ?? 'NULL') . "': " . $d->count . " records\n";
}

echo "\n2. DONASI_DISETUJUI TABLE:\n";
$approved_count = \App\Models\DonasiDisetujui::count();
echo "   Total records: " . $approved_count . "\n";
if ($approved_count > 0) {
    echo "   Sample records:\n";
    $samples = \App\Models\DonasiDisetujui::limit(3)->get();
    foreach ($samples as $a) {
        echo "      ID: " . $a->id . ", Name: " . $a->donor_name . ", Amount: " . $a->amount . ", Approved at: " . $a->approved_at . "\n";
    }
}

echo "\n3. DONASI_DITOLAK TABLE:\n";
$rejected_count = \App\Models\DonasiDitolak::count();
echo "   Total records: " . $rejected_count . "\n";
if ($rejected_count > 0) {
    echo "   Sample records:\n";
    $samples = \App\Models\DonasiDitolak::limit(2)->get();
    foreach ($samples as $r) {
        echo "      ID: " . $r->id . ", Name: " . $r->donor_name . ", Amount: " . $r->amount . ", Rejected at: " . $r->rejected_at . "\n";
    }
}

echo "\n4. ISSUE SUMMARY:\n";
echo "   If there are records in donasis table with status='approved' or 'rejected',\n";
echo "   it means the app is setting the status instead of deleting and moving to\n";
echo "   the appropriate table. This is the ROOT CAUSE of the issue!\n";

// Check if there's an older update method being used
echo "\n5. CHECKING FOR DUPLICATE UPDATE LOGIC:\n";
$approved_in_donasi = \App\Models\Donasi::where('status', 'approved')->count();
$rejected_in_donasi = \App\Models\Donasi::where('status', 'rejected')->count();

if ($approved_in_donasi > 0 || $rejected_in_donasi > 0) {
    echo "   ⚠ PROBLEM FOUND!\n";
    echo "   - " . $approved_in_donasi . " records have status='approved' in donasis table\n";
    echo "   - " . $rejected_in_donasi . " records have status='rejected' in donasis table\n";
    echo "\n   These records should be in donasi_disetujui and donasi_ditolak tables instead!\n";
}

echo "\n=== END CHECK ===\n";
