<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm(Request $request)
    {
        // Store redirect URL if provided
        if ($request->has('redirect')) {
            $request->session()->put('url.intended', $request->redirect);
        }
        
        return view('auth.login');
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Check if there's an intended URL (e.g., from matches page)
            $intended = $request->session()->pull('url.intended', null);
            
            // If intended URL is matches page, redirect there
            if ($intended && str_contains($intended, '/matches')) {
                return redirect($intended)->with('success', 'Selamat datang!');
            }

            // Redirect based on user role
            return match($user->role) {
                'admin' => redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang, Admin!'),
                'petugas' => redirect()->intended(route('petugas.dashboard'))->with('success', 'Selamat datang, Petugas!'),
                default => redirect()->intended(url('/'))->with('success', 'Selamat datang!'),
            };
        }

        throw ValidationException::withMessages([
            'email' => ['Email atau password yang Anda masukkan salah.'],
        ]);
    }

    /**
     * Show the registration form.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle a registration request.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone ?? null,
            'password' => Hash::make($request->password),
            'role' => 'user', // Always set to 'user' for registration
            'email_verified_at' => now(),
        ]);

        Auth::login($user);

        return redirect()->to('/')->with('success', 'Registrasi berhasil! Selamat datang di FootTicket.');
    }

    /**
     * Handle a logout request.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}
