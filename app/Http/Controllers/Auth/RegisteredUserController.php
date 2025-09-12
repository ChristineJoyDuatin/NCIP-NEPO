<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ApplicantRegistration; // ✅ use applicant model, not User
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:applicant_registrations,email'],
            'contact'    => ['nullable', 'string', 'max:20'],
            'address'    => ['nullable', 'string', 'max:255'],
            'tribe'      => ['nullable', 'string', 'max:255'],
            'leader'     => ['nullable', 'string', 'max:255'],
            'password'   => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        ApplicantRegistration::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'name'       => $request->first_name.' '.$request->last_name,
            'email'      => $request->email,
            'contact'    => $request->contact,
            'address'    => $request->address,
            'tribe'      => $request->tribe,
            'leader'     => $request->leader,
            'password'   => Hash::make($request->password),
            'status'     => 'pending',
        ]);

        return redirect()->route('login')
            ->with('success', 'Your registration has been submitted and is pending admin approval.');
    }
}
