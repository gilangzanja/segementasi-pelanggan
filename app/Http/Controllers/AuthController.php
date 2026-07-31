<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Simple validation
        $credentials = $request->only(['username', 'password']);

        $errors = [];
        if (empty($credentials['username'])) {
            $errors['username'] = 'Username wajib diisi.';
        }
        if (empty($credentials['password'])) {
            $errors['password'] = 'Password wajib diisi.';
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->withInput();
        }

        // Attempt login
        if (Auth::attempt([
            'username' => $credentials['username'],
            'password' => $credentials['password']
        ])) {

            $request->session()->regenerate();

            $role = Auth::user()->role;

            return $this->redirectByRole($role)
                ->with('success', 'Login berhasil!');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.'
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Logout berhasil!');
    }

    /**
     * Redirect sesuai role user (DISAMAKAN DENGAN ROUTE KAMU)
     */
    private function redirectByRole($role)
    {
        return match ($role) {
            'admin' => redirect('/dashboard'),
            'gudang' => redirect('/gudang'),
            'owner' => redirect('/owner/dashboard'),
            default => redirect('/dashboard'),
        };
    }
}
