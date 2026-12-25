<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    // Menampilkan halaman login.
    public function create(): View
    {
        return view('auth.login');
    }

    // Memvalidasi kredensial dan jenis akun, lalu memproses autentikasi pengguna.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
            'user_role' => ['required', 'in:penghuni,admin'],
        ]);

        $role = $validated['user_role'] === 'admin'
            ? 'admin'
            : 'tenant';

        $identifier = $validated['username'];

        $user = User::query()
            ->where(function ($query) use ($identifier) {
                $query->where('email', $identifier)
                    ->orWhere('username', $identifier);
            })
            ->where('role', $role)
            ->where('is_active', true)
            ->first();

        if (!$user || !Hash::check(
            $validated['password'],
            $user->password
        )) {
            throw ValidationException::withMessages([
                'username' => 'Nama pengguna, password, atau jenis akun tidak sesuai.',
            ]);
        }

        Auth::login($user);

        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('tenant.dashboard');
    }

    // Mengakhiri sesi autentikasi dan mengarahkan pengguna ke halaman login.
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
