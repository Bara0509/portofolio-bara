<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('login');
    }

    // Memproses login
    public function login(Request $request)
    {
        $credentials =$request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {$request->session()->regenerate();

            return redirect()->route('dashboard');
        }

        return back()
            ->withErrors(['email' => 'Email atau password salah!'])
            ->onlyInput('email');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('register');
    }

    // Memproses registrasi akun baru
    public function register(Request $request)
    {
        $validated =$request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);$request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // Menampilkan halaman portofolio / dashboard
    public function dashboard()
    {
        return view('dashboard');
    }

    // Memproses logout dan kembali ke halaman portofolio
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();$request->session()->regenerateToken();

        return redirect()->route('home');
    }
}