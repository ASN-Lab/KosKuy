<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'role' => 'required|in:student,owner,seller',
            'bank_name' => 'required_if:role,owner,seller|nullable|string|max:100',
            'bank_number' => 'required_if:role,owner,seller|nullable|string|max:50',
            'bank_holder' => 'required_if:role,owner,seller|nullable|string|max:100',
            'terms' => 'required|accepted',
        ]);

        $user = \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'phone' => $data['phone'],
            'role' => $data['role'],
            'bank_name' => $data['bank_name'] ?? null,
            'bank_number' => $data['bank_number'] ?? null,
            'bank_holder' => $data['bank_holder'] ?? null,
        ]);

        Auth::login($user);

        return redirect()->intended($this->homeFor($user));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended($this->homeFor(Auth::user()));
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function homeFor($user): string
    {
        if ($user->role === 'admin') {
            return '/admin';
        } elseif ($user->role === 'owner') {
            return route('owner.dashboard');
        } elseif ($user->role === 'seller') {
            return route('seller.dashboard');
        }
        return route('dashboard');
    }
}