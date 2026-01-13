<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            /** @var \App\Models\User $user */

            // Redirect based on role
            if ($user->isPenyediaWisata()) {
                return redirect()->intended(route('penyediaWisata.dashboard'));
            }
            if ($user->isPenyediaPenginapan()) {
                return redirect()->intended(route('penyediaPenginapan.dashboard'));
            }
            if ($user->isTourGuide()) {
                return redirect()->intended(route('tourGuide.dashboard'));
            }

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:6'],
            'role' => ['required', 'in:pengunjung,penyedia_wisata,penyedia_penginapan,tour_guide'],
            'phone' => ['nullable', 'string', 'max:20'],

        ]);

        $role = $request->role ?? 'pengunjung';
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            'phone' => $request->phone,
        ]);

        if ($role === 'pengunjung') {
            Auth::login($user);
            return redirect()->route('home');
        }

        return redirect()->route('login')->with('info', 'Pendaftaran berhasil! Akun Anda (' . ucfirst($role) . ') sedang menunggu persetujuan Admin. Silakan coba login setelah disetujui.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
