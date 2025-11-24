<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\Donasi;
use App\Models\DonasiDisetujui;
use App\Models\DonasiDitolak;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    

    public function index(Request $request)
{
    $userId = Auth::id();
    $search = $request->has('search') ? $request->search : null;

    $query1 = Donasi::where('user_id', $userId)->where('status', 'pending');
    $query2 = DonasiDitolak::where('user_id', $userId);
    $query3 = DonasiDisetujui::where('user_id', $userId);

    if ($search) {
        $query1->where(function($q) use ($search) {
            $q->where('tree_type', 'like', '%' . $search . '%')
              ->orWhere('donor_name', 'like', '%' . $search . '%');
        });
        $query2->where(function($q) use ($search) {
            $q->where('tree_type', 'like', '%' . $search . '%')
              ->orWhere('donor_name', 'like', '%' . $search . '%');
        });
        $query3->where(function($q) use ($search) {
            $q->where('tree_type', 'like', '%' . $search . '%')
              ->orWhere('donor_name', 'like', '%' . $search . '%');
        });
    }

    $pendingDonations = $query1->orderBy('created_at', 'desc')->get();
    $rejectedDonations = $query2->orderBy('created_at', 'desc')->get();
    $approvedDonations = $query3->orderBy('created_at', 'desc')->get();

    return view('notifications.index', compact('pendingDonations', 'rejectedDonations', 'approvedDonations'));
}

   

    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        if ($notification->user_id == Auth::id()) {
            $notification->update(['is_read' => true]);
        }
        return redirect()->back();
    }

    public function markAllAsRead()
    {
        Notification::where('user_id', Auth::id())->update(['is_read' => true]);
        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    public function delete($id)
    {
        $notification = Notification::findOrFail($id);
        if ($notification->user_id == Auth::id()) {
            $notification->delete();
        }
        return redirect()->back()->with('success', 'Notifikasi telah dihapus.');
    }
}
