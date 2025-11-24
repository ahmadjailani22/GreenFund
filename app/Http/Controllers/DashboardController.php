<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DonasiDisetujui;
use App\Models\TreeSpecies;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::check() && Auth::user()->email === 'april23042005@gmail.com') {
            return view('admin.dashboard');
        } else {
            $approvedDonations = Auth::check() ? DonasiDisetujui::where('user_id', Auth::id())->get() : collect();
            $treeSpecies = TreeSpecies::all();
            return view('dashboard', compact('approvedDonations', 'treeSpecies'));
        }
    }
}
