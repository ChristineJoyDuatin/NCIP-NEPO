<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicantRegistration; 
use App\Models\IPAccount; 
use Illuminate\Http\Request;

class AccountApprovalController extends Controller
{
    /**
     * Show all pending applicant registrations (with search option).
     */
    public function index(Request $request)
    {
        $query = ApplicantRegistration::where('status', 'pending');

        // ✅ Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('contact', 'LIKE', "%{$search}%"); // 👈 idagdag contact search
            });
        }

        $pendingAccounts = $query->get();

        return view('admin.applicants.pending_accounts', compact('pendingAccounts'));
    }

    /**
     * Approve an applicant → move to ip_accounts table.
     */
    public function approve($id)
    {
        $applicant = ApplicantRegistration::findOrFail($id);

        // ✅ Insert into ip_accounts
        IPAccount::create([
            'first_name' => $applicant->first_name,
            'last_name'  => $applicant->last_name,
            'name'       => $applicant->first_name . ' ' . $applicant->last_name,
            'email'      => $applicant->email,
            'contact'    => $applicant->contact, // 👈 ensure saved
            'address'    => $applicant->address,
            'tribe'      => $applicant->tribe,
            'leader'     => $applicant->leader,
            'password'   => $applicant->password, // already hashed
            'role'       => 'indigenous',
            'status'     => 'active',
        ]);

        // ✅ Update applicant status to approved
        $applicant->status = 'approved';
        $applicant->save();

        return redirect()->route('admin.applicants.pending')
                         ->with('success', 'Account approved and moved to IP Accounts.');
    }

    /**
     * Decline an applicant → mark as declined.
     */
    public function decline($id)
    {
        $applicant = ApplicantRegistration::findOrFail($id);
        $applicant->status = 'declined';
        $applicant->save();

        return redirect()->route('admin.applicants.pending')
                         ->with('error', 'Account declined successfully.');
    }

    /**
     * Show all approved accounts from ip_accounts (with search + pagination).
     */
    public function approvedAccounts(Request $request)
    {
        $query = IPAccount::where('status', 'active');

        // ✅ Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('contact', 'LIKE', "%{$search}%"); // 👈 kasama contact
            });
        }

        $approvedUsers = $query->paginate(10);

        return view('admin.applicants.accounts', compact('approvedUsers'));
    }
}
