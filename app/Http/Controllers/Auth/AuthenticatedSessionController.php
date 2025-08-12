<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login page.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle the login request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authenticate user via LoginRequest
        $request->authenticate();

        // Regenerate session for security
        $request->session()->regenerate();

        $user = auth()->user();

        // Redirect based on role
        if (method_exists($user, 'hasRole')) { // If using Spatie roles
            if ($user->hasRole('admin'))  return redirect()->route('admin.dashboard');
            if ($user->hasRole('buyer'))  return redirect()->route('buyer.dashboard');
            if ($user->hasRole('seller')) return redirect()->route('seller.dashboard');
        } else { // If using "role" column
            if ($user->role === 'admin')  return redirect()->route('admin.dashboard');
            if ($user->role === 'buyer')  return redirect()->route('buyer.dashboard');
            if ($user->role === 'seller') return redirect()->route('seller.dashboard');
        }

        // Fallback
        return redirect()->route('dashboard');
    }

    /**
     * Logout the user.
     */
    public function destroy(\Illuminate\Http\Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
