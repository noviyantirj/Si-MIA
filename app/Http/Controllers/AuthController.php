<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($data['email']);
        $password = $data['password'];
        $remember = $request->boolean('remember');

        // Terima email admin, username pengguna, dan email lama @example.com.
        $attempts = [
            ['email' => $login, 'password' => $password],
            ['username' => $login, 'password' => $password],
        ];

        if (! str_contains($login, '@')) {
            $attempts[] = ['email' => $login.'@example.com', 'password' => $password];
        }

        foreach ($attempts as $credentials) {
            if (Auth::attempt($credentials, $remember)) {
                $request->session()->regenerate();

                return redirect()->intended(route('dashboard'));
            }
        }

        throw ValidationException::withMessages([
            'email' => 'Email/username atau password salah.',
        ]);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-zA-Z0-9._-]+$/', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda minus.',
            'username.unique' => 'Username sudah dipakai, pilih yang lain.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $username = strtolower(trim($data['username']));

        if (User::where('username', $username)->orWhere('email', $username.'@simia.local')->exists()) {
            throw ValidationException::withMessages([
                'username' => 'Username sudah dipakai, pilih yang lain.',
            ]);
        }

        $user = User::create([
            'name' => $username,
            'username' => $username,
            'email' => $username.'@simia.local',
            'password' => $data['password'],
            'role' => 'peminjam',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('status', 'Akun berhasil dibuat. Selamat datang, '.$user->displayName().'!');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
