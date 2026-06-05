<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show Login Page
     */
    public function create(Request $request): View
    {
        // Admin Login Page
        if ($request->routeIs('admin.login')) {

            return view('backend.auth.login');
        }

        // Frontend User Login
        return view('frontend.pages.auth.login');
    }

    /**
     * Login Logic
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->remember)) {

            $request->session()->regenerate();

            // Admin Login
            if ($request->routeIs('admin.login.store')) {

                if (Auth::user()->user_type == 'admin') {

                    return redirect()->route('dashboard.index')
                        ->with('success', 'Login successful');
                }

                Auth::logout();

                return back()->with(
                    'error',
                    'Only admin can login here'
                );
            }

            // Frontend User Login
            if (Auth::user()->user_type == 'admin') {

                Auth::logout();

                return back()->with(
                    'error',
                    'Admin use admin login page'
                );
            }

            return redirect()->route('account.account-page')
                ->with('success', 'Login successful');
        }

        return back()->with(
            'error',
            'Invalid email or password'
        );
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('pages.index')
            ->with('success', 'Logout successful');
    }
}