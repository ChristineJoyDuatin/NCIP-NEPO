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
use App\Models\ApplicantRegistration;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

public function store(LoginRequest $request): RedirectResponse
{
    $credentials = $request->only('email', 'password');

    // 1️⃣ Admin / Staff login
    if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
        $request->session()->regenerate();
        $user = Auth::guard('web')->user();

        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        if ($user->role === 'staff') return redirect()->route('staff.profile');

        return redirect()->route('dashboard');
    }

    // 2️⃣ Applicant login
    $applicant = ApplicantRegistration::where('email', $credentials['email'])->first();

    if ($applicant) {
        // Case-insensitive status check
        $status = strtolower($applicant->status);

        if ($status === 'pending') {
            return back()->withErrors([
                'email' => 'Your account is still pending. Waiting for approval.'
            ]);
        }

        if ($status === 'declined') {
            return back()->withErrors([
                'email' => 'Your account has been declined. Please contact the office.'
            ]);
        }

        // Check password
        if (Hash::check($credentials['password'], $applicant->password)) {
            Auth::guard('applicant')->login($applicant, $request->boolean('remember'));
            $request->session()->regenerate();
            return redirect()->route('applicant.dashboard');
        }

        // Wrong password
        return back()->withErrors([
            'password' => 'The provided password is incorrect.'
        ]);
    }

    // Email not found
    return back()->withErrors([
        'email' => 'No account found with this email.'
    ]);
}


    // Email not found
    return back()->withErrors([
        'email' => 'No account found with this email.'
    ]);
}

    public function destroy(Request $request): RedirectResponse
    {
        if (Auth::guard('applicant')->check()) {
            Auth::guard('applicant')->logout();
        } else {
            Auth::guard('web')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
