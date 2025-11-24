<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage; // <--- BARIS INI HILANG! HARUS DITAMBAHKAN
use App\Models\User;


class AuthController extends Controller
{
    // Tampilkan halaman login
    public function loginPage()
    {
        return view('auth.login');
    }

    // Proses login
    public function loginProcess(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Regeneration session ID to prevent session fixation attacks
            $request->session()->regenerate();
            return redirect('/'); // arahkan ke halaman utama
        }

        return back()->with('error', 'Email atau password salah!')->withInput($request->only('email')); // Added back input
    }

    // Halaman Register
    public function registerPage()
    {
        return view('auth.signup');
    }

    // Proses Register
    public function registerProcess(Request $request)
    {
        $request->validate([
            'username' => 'required|min:3|max:50',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'password_confirm' => 'required|same:password',
        ]);

        // Simpan ke database
        User::create([
            'name' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat, silakan login!');
    }

    /**
     * Mengelola upload foto profil.
     */
   // app/Http/Controllers/AuthController.php

public function uploadPhoto(Request $request)
{
    $request->validate([
        'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
    ]);

    $user = Auth::user();

    // Hapus foto lama jika ada
    if ($user->photo && file_exists(public_path($user->photo))) {
        unlink(public_path($user->photo));
    }

    // Upload foto baru ke public/profile
    $filename = $request->file('photo')->hashName();
    $request->file('photo')->move(public_path('profile'), $filename);
    $user->photo = 'profile/' . $filename;
    $user->save();

    return back()->with('success', 'Foto profil berhasil diperbarui!');
}
    // Tambahkan metode Logout untuk otorisasi penuh
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah berhasil logout.');
    }
}