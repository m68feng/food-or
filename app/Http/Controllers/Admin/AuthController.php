<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (session('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $admin = AdminUser::query()->where('username', $credentials['username'])->first();

        if ($admin && $admin->verifyPassword($credentials['password'])) {
            $request->session()->regenerate();
            session([
                'admin_id'   => $admin->id,
                'admin_name' => $admin->username,
            ]);

            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Welcome back, ' . $admin->username . '!');
        }

        return back()
            ->withErrors(['username' => 'Invalid username or password.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_id', 'admin_name']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'You have been logged out.');
    }
}
