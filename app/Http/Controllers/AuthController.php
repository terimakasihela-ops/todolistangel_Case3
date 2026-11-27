<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

   public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        // 1. Cari user berdasarkan username di database
        $user = User::where('username', $request->username)->first();

        // 2. Cek apakah usernamenya ada dan passwordnya cocok
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        // 3. Kalau salah, kembalikan pesan error
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput();
    }
    public function showRegister()
    {
        return view('auth.register');
    }

   public function register(Request $request)
{
    // Validasi data termasuk 'name'
    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:users',
        'password' => 'required|min:6|confirmed',
    ]);

    // Simpan ke database
    \App\Models\User::create([
        'name' => $request->name,
        'username' => $request->username,
        'password' => \Illuminate\Support\Facades\Hash::make($request->password),
    ]);

    return redirect('/login')->with('success', 'Akun berhasil dibuat, silakan login!');
}

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}