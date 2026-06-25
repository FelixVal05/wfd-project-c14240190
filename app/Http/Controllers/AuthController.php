<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau password salah.']);
        }

        if (Auth::user()->isBanned()) {
            $ban = Auth::user()->ban;
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Your account is banned until '.$ban->banned_until->format('d M Y H:i').'. Reason: '.$ban->reason,
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended($this->redirectByRole());
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'original_role' => 'user',
        ]);
        $user->wallet()->create(['balance' => 0]);
        Auth::login($user);

        return redirect()->route('user.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectByRole(): string
    {
        return match (Auth::user()->role) {
            'admin' => route('admin.dashboard'),
            'customer_support' => route('cs.dashboard'),
            'seller' => route('seller.dashboard'),
            default => route('user.dashboard'),
        };
    }
}
