<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\Tree;
use App\Models\Donasi;
use App\Models\Donation;
use App\Models\User;
use App\Models\DonasiDisetujui;
use App\Models\DonasiDitolak;
use App\Models\TreeSpecies;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\DonationApproved;

class DonationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->has('search') ? $request->search : null;

        $query1 = Donasi::where('status', 'pending');
        $query2 = DonasiDisetujui::query();
        $query3 = DonasiDitolak::query();

        if ($search) {
            $query1->where(function($q) use ($search) {
                $q->where('donor_name', 'like', '%' . $search . '%')
                  ->orWhere('tree_type', 'like', '%' . $search . '%')
                  ->orWhere('donor_email', 'like', '%' . $search . '%');
            });
            $query2->where(function($q) use ($search) {
                $q->where('donor_name', 'like', '%' . $search . '%')
                  ->orWhere('tree_type', 'like', '%' . $search . '%')
                  ->orWhere('donor_email', 'like', '%' . $search . '%');
            });
            $query3->where(function($q) use ($search) {
                $q->where('donor_name', 'like', '%' . $search . '%')
                  ->orWhere('tree_type', 'like', '%' . $search . '%')
                  ->orWhere('donor_email', 'like', '%' . $search . '%');
            });
        }

        $pendingDonations = $query1->orderBy('created_at', 'desc')->get();
        $approvedDonations = $query2->orderBy('created_at', 'desc')->get();
        $rejectedDonations = $query3->orderBy('created_at', 'desc')->get();
        return view('donations.index', compact('pendingDonations', 'approvedDonations', 'rejectedDonations'));
    }

    public function showDonateForm()
    {
        $treeSpecies = TreeSpecies::all();
        return view('donate', compact('treeSpecies'));
    }

    public function store(Request $request)
    {
        $treeSpeciesNames = TreeSpecies::pluck('name')->toArray();
        
        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'tree_type' => 'nullable|string|in:' . implode(',', $treeSpeciesNames),
            'donor_name' => 'required|string|max:255',
            'donor_email' => 'nullable|email',
            'donor_phone' => 'required|string|max:20',
            'method' => 'required|string|in:bank_transfer,e_wallet,qris',
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'message' => 'nullable|string|max:255',
        ]);

        $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

        Donasi::create([
            'user_id' => Auth::id(),
            'project_id' => $request->input('project_id') ?? 0,
            'donor_name' => $request->input('donor_name'),
            'donor_email' => $request->input('donor_email'),
            'donor_phone' => $request->input('donor_phone'),
            'amount' => $request->input('amount'),
            'method' => $request->input('method'),
            'message' => $request->input('message'),
            'payment_proof' => $paymentProofPath,
            'tree_type' => $request->input('tree_type'),
            'status' => 'pending',
        ]);

        // Notify admin
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'type' => 'new_donation',
                'message' => 'A new donation has been submitted.',
            ]);
        }

        return redirect()->route('donasi_sukses');
    }

    public function approve($id)
    {
        try {
            $donation = Donasi::findOrFail($id);

            $approvedDonation = DonasiDisetujui::create([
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

            Tree::create([
                'donation_id' => $donation->id,
                'species' => $approvedDonation->tree_type,
                'lat' => 0,
                'lng' => 0,
                'status' => 'planted',
                'planted_by' => Auth::id(),
                'project_id' => 0,
            ]);

            Notification::create([
                'user_id' => $donation->user_id,
                'type' => 'donation_approved',
                'message' => 'Donasi Anda telah disetujui! Pohon akan segera ditanam.',
                'donation_id' => $approvedDonation->id,
            ]);

            $user = User::find($donation->user_id);
            if ($user && $user->email) {
                Mail::to($user->email)->send(new DonationApproved($donation));
            }

            $donation->delete();

            return redirect()->route('donations.index')->with('success', 'Donasi telah disetujui dan dipindahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
    public function donate($tree = null)
    {
        $treeSpecies = TreeSpecies::all();
        
        if (!$tree) {
            return view('donate', compact('treeSpecies'));
        }

        return view('donate', [
            'tree' => $tree,
            'treeSpecies' => $treeSpecies
        ]);
    }


    public function reject($id)
    {
        $donation = Donasi::findOrFail($id);

        DonasiDitolak::create([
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

        Notification::create([
            'user_id' => $donation->user_id,
            'type' => 'donation_rejected',
            'message' => 'Donasi Anda telah ditolak.',
        ]);

        $donation->delete();

        return redirect()->route('donations.index')->with('success', 'Donasi telah ditolak dan dipindahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $donation = Donasi::findOrFail($id);
        $oldStatus = $donation->status;
        $newStatus = $request->input('status');

        $donation->update(['status' => $newStatus]);

        if ($newStatus == 'approved' && $oldStatus != 'approved') {
            // Insert into donasi_disetujui
            $approvedDonation = DonasiDisetujui::create([
                'user_id' => Auth::check() ? Auth::id() : 0,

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

            // Create tree
            Tree::create([
                'donation_id' => $donation->id,
                'species' => $approvedDonation->tree_type,
                'lat' => 0,
                'lng' => 0,
                'status' => 'planted',
                'planted_by' => Auth::id(),
                'project_id' => 0,
            ]);

            // Notify user
            Notification::create([
                'user_id' => $donation->user_id,
                'type' => 'donation_approved',
                'message' => 'Your donation has been approved! A tree will be planted soon.',
                'donation_id' => $approvedDonation->id,
            ]);

            // Send email notification
            $user = User::find($donation->user_id);
            if ($user && $user->email) {
                Mail::to($user->email)->send(new DonationApproved($donation));
            }
        } elseif ($newStatus == 'rejected' && $oldStatus != 'rejected') {
            // Insert into donasi_ditolak
            $rejectedDonation = DonasiDitolak::create([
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

            // Notify user
            Notification::create([
                'user_id' => $donation->user_id,
                'type' => 'donation_rejected',
                'message' => 'Donasi Anda telah ditolak.',
            ]);

            // Delete from donasis table
            $donation->delete();

            return redirect()->route('donations.index')->with('success', 'Donasi telah ditolak dan dipindahkan.');
        }
    }

    public function showSuccess()
    {
        return view('donasi_sukses');
    }

    public function undoApprove($id)
    {
        $donation = DonasiDisetujui::findOrFail($id);

        Donasi::create([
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
            'status' => 'pending',
        ]);

        Tree::where('donation_id', $id)->delete();
        $donation->delete();

        return redirect()->route('donations.index')->with('success', 'Persetujuan donasi dibatalkan dan dikembalikan ke status pending.');
    }

    public function undoReject($id)
    {
        $donation = DonasiDitolak::findOrFail($id);

        Donasi::create([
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
            'status' => 'pending',
        ]);

        $donation->delete();

        return redirect()->route('donations.index')->with('success', 'Penolakan donasi dibatalkan dan dikembalikan ke status pending.');
    }
}
