<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['nullable', 'string', 'max:160', 'required_without:email'],
            'email' => ['nullable', 'string', 'max:160', 'required_without:login'],
            'password' => ['required', 'string'],
        ]);

        $login = $validated['login'] ?? $validated['email'];
        $password = $validated['password'];

        $user = User::query()
            ->where('email', $login)
            ->orWhere('username', $login)
            ->first();

        if (!$user || !Hash::check($password, $user->password)) {
            return back()
                ->withErrors(['login' => 'The provided credentials do not match our records.'])
                ->onlyInput('login');
        }

        /*
        |--------------------------------------------------------------------------
        | Optional Status Check
        |--------------------------------------------------------------------------
        | Agar users table mein status column hai, to ye check useful hai.
        | Example status values: active, inactive, pending, blocked
        */
        if (isset($user->status) && $user->status !== 'active') {
            return back()
                ->withErrors(['login' => 'Your account is not active. Please contact the school office.'])
                ->onlyInput('login');
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        $user->loadMissing('role');

$dashboardRoute = $user->dashboardRoute();

if ($dashboardRoute === 'login') {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return back()
        ->withErrors(['login' => 'Your account role is missing or invalid. Please contact admin.'])
        ->onlyInput('login');
}

return redirect()
    ->route($dashboardRoute)
    ->with('success', 'Welcome back, ' . $user->name . '.');
    }

    public function forgot(): View
    {
        return view('auth.forgot');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'You have been logged out securely.');
    }
}
