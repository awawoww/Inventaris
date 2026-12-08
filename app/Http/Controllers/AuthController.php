<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRouteName());
        }

        return view('auth.login', [
            'preferredRole' => $request->query('role'),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identity.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $identity = trim($credentials['identity']);
        $field = str_contains($identity, '@') ? 'email' : 'username';

        $user = User::where($field, $identity)->first();

        if ($user === null || ! Auth::attempt([$field => $identity, 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()->withErrors([
                'identity' => 'Username/email atau kata sandi tidak sesuai.',
            ])->onlyInput('identity');
        }

        if (! $user->isAktif()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'identity' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin Sistem.',
            ])->onlyInput('identity');
        }

        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);

        return redirect()->intended(route($user->dashboardRouteName()))
            ->with('success', 'Selamat datang kembali, '.$user->name.'.');
    }

    public function quickLogin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'exists:users,username'],
        ]);

        $user = User::where('username', $validated['username'])->firstOrFail();

        if (! $user->isAktif()) {
            return back()->withErrors([
                'identity' => 'Akun '.$user->name.' sedang dinonaktifkan.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);

        AktivitasLog::create([
            'user_id' => $user->id,
            'deskripsi' => $user->name.' masuk ke ruang kerja '.$user->roleLabel(),
        ]);

        return redirect()->route($user->dashboardRouteName())
            ->with('success', 'Masuk sebagai '.$user->name.' ('.$user->roleLabel().').');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Anda telah keluar dari sistem.');
    }
}
