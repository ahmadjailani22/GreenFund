<?php
namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class DonationController extends Controller
{
public function store(Request $request)
{
$data = $request->validate([
'user_id'=>'required|exists:users,id',
'project_id'=>'nullable|exists:projects,id',
'amount'=>'required|numeric|min:1',
'payment_method'=>'nullable|string',
]);


DB::transaction(function() use ($data) {
$don = Donation::create($data + ['status'=>'success']);
if ($data['project_id']) {
$project = Project::find($data['project_id']);
$project->increment('collected_amount', $data['amount']);
}
});


return response()->json(['message'=>'Terima kasih, donasi berhasil.'],201);
}
}