<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Models\IpAccount;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // 1️⃣ Try to authenticate against users table (admin/staff)
        try {
            $request->authenticate();

            $request->session()->regenerate();

            $user = auth()->user();
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'staff') {
                return redirect()->route('staff.dashboard');
            } else {
                return redirect()->route('dashboard');
            }
        } catch (\Exception $e) {
            // If not found in users table, try ip_accounts
        }

        // 2️⃣ Check ip_accounts table for applicant (lahat dito ay approved na)
        $credentials = $request->only('email', 'password');
        $applicant = IpAccount::where('email', $credentials['email'])->first();

        if ($applicant && Hash::check($credentials['password'], $applicant->password)) {
            Auth::guard('applicant')->login($applicant, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->route('applicant.dashboard');
        }

        // 3️⃣ Invalid credentials
        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if (Auth::guard('applicant')->check()) {
            Auth::guard('applicant')->logout();
        } else {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
