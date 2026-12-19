<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        $mapFile = public_path('assets/img/peta-jombang-data.json');
        $mapData = is_file($mapFile) ? json_decode((string) file_get_contents($mapFile), true) : [];

        return view('auth.login', [
            'mapData' => is_array($mapData) ? $mapData : [],
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:60'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt([
            'username' => trim($credentials['username']),
            'password' => $credentials['password'],
        ])) {
            $request->session()->regenerate();

            $user = Auth::user();
            if ($user) {
                AuditLog::create([
                    'user_id'     => $user->id,
                    'username'    => $user->username,
                    'action'      => 'LOGIN',
                    'section'     => 'auth',
                    'satker_kode' => '',
                    'tahun'       => null,
                    'detail'      => 'Login berhasil via Laravel',
                ]);
            }

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withInput($request->only('username'))
            ->withErrors(['username' => 'Username atau password tidak sesuai.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar dari sistem. Silakan masuk kembali.');
    }

    public function changeOwnPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password'     => ['required', 'string', 'min:5', 'max:100', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required'     => 'Password baru wajib diisi.',
            'new_password.min'          => 'Password baru minimal 5 karakter.',
            'new_password.confirmed'    => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = $request->user();
        if (! $user || ! Hash::check($data['current_password'], (string) $user->password_hash)) {
            return back()->with('error', 'Password saat ini tidak sesuai.');
        }

        $user->update(['password_hash' => Hash::make($data['new_password'])]);

        AuditLog::create([
            'user_id'     => $user->id,
            'username'    => $user->username,
            'action'      => 'UPDATE',
            'section'     => 'profil',
            'satker_kode' => '',
            'tahun'       => null,
            'detail'      => 'Mengubah password akun sendiri',
        ]);

        return back()->with('success', 'Password akun Anda berhasil diperbarui.');
    }
}
