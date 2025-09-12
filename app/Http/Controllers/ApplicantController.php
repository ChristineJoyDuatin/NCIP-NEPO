<?php

namespace App\Http\Controllers;

use App\Models\IpApplicant;
use App\Models\IpRecord;
use App\Models\IpAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class ApplicantController extends Controller
{
    /**
     * Display a listing of the applicants (with optional search).
     */
    public function index(Request $request)
    {
        $query = IpApplicant::query();

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('ip_group', 'like', "%{$search}%")
                  ->orWhere('municipality', 'like', "%{$search}%");
            });
        }

        $applicants = $query->latest()->paginate(10);

        return view('admin.applicants.index', compact('applicants'));
    }

    /**
     * Show a single applicant's detail view.
     */
    public function show($id)
    {
        $applicant = IpApplicant::findOrFail($id);
        return view('admin.applicants.show', compact('applicant'));
    }

    /**
     * Approve an applicant (move to ip_records and delete from applicants table).
     */
    public function approve($id)
    {
        $applicant = IpApplicant::findOrFail($id);

        // Move to ip_records (kasama na contact)
        $recordData = $applicant->only([
            'first_name',
            'last_name',
            'sex',
            'ip_group',
            'birth_date',
            'origin_province',
            'origin_municipality',
            'origin_barangay',
            'province',
            'municipality',
            'barangay',
            'census_date',
            'civil_status',
            'religion',
            'ncip_number',
            'occupation',
            'income',
            'pwd',
            'educational_level',
            'degree',
            'image',
            'contact', // 🟢 idinagdag
        ]);

        $recordData['is_archived'] = false;

        IpRecord::create($recordData);

        // Delete the original applicant record
        $applicant->delete();

        return redirect()->route('admin.applicants.index')
            ->with('success', 'Applicant approved and moved to IP Records.');
    }

    /**
     * Show only approved accounts (IpRecords).
     */
    public function approvedAccounts(Request $request)
    {
        $search = $request->input('search');

        $approvedUsers = IpRecord::when($search, function ($query, $search) {
                $query->where('first_name', 'like', "%$search%")
                      ->orWhere('last_name', 'like', "%$search%")
                      ->orWhere('ip_group', 'like', "%$search%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.applicants.accounts', compact('approvedUsers'));
    }

    /**
     * Show only pending accounts (IpApplicants not yet approved).
     */
    public function pendingAccounts(Request $request)
    {
        $search = $request->input('search');

        $pendingUsers = IpApplicant::when($search, function ($query, $search) {
                $query->where('first_name', 'like', "%$search%")
                      ->orWhere('last_name', 'like', "%$search%")
                      ->orWhere('ip_group', 'like', "%$search%")
                      ->orWhere('municipality', 'like', "%$search%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.applicants.pending_accounts', compact('pendingUsers'));
    }

    /**
     * Edit a specific user account.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.applicants.edit', compact('user'));
    }

    /**
     * Update a specific user account.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:users,email,{$id}",
            'role' => 'required|in:admin,staff,ip',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ]);

        return redirect()->route('admin.applicants.accounts')
            ->with('success', 'User account updated successfully.');
    }

    /**
     * Approve a pending user (change status to active).
     */
    public function approveUser($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'active';
        $user->save();

        return back()->with('success', 'User account approved successfully.');
    }

    /**
     * Reject a pending user (change status to inactive).
     */
    public function rejectUser($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'inactive';
        $user->save();

        return back()->with('error', 'User account has been rejected.');
    }

    /**
     * 🟡 Pending IP Accounts (IpAccount model).
     */
    public function pendingIpAccounts()
    {
        $pendingUsers = IpAccount::where('status', 'pending')->paginate(10);
        return view('admin.applicants.pending_accounts', compact('pendingUsers'));
    }

    /**
     * Approve IP Account.
     */
    public function approveIpAccount($id)
    {
        $account = IpAccount::findOrFail($id);
        $account->status = 'approved';
        $account->save();

        // ✅ Check kung may existing User gamit email ng IP Account
        $existingUser = User::where('email', $account->email)->first();

        if (!$existingUser) {
            // Gumawa ng bagong User record para makapag-login
            User::create([
                'name' => $account->first_name . ' ' . $account->last_name,
                'email' => $account->email,
                'password' => Hash::make('password123'), // Default password
                'role' => 'ip', // Applicant role
                'status' => 'active',
            ]);
        }

        return back()->with('success', 'IP Account approved successfully and login created.');
    }

    /**
     * Reject IP Account.
     */
    public function rejectIpAccount($id)
    {
        $account = IpAccount::findOrFail($id);
        $account->status = 'rejected';
        $account->save();

        return back()->with('error', 'IP Account rejected.');
    }

    /**
     * ===========================
     * 🟢 Applicant Side
     * ===========================
     */

    /**
     * Applicant Dashboard (for logged-in applicant).
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Hanapin record kung na-transfer na sa ip_records
        $record = IpRecord::where('name', $user->name)->first();

        // Hanapin application status kung nasa ip_applicants pa
        $application = IpApplicant::where('first_name', $user->first_name)
            ->where('last_name', $user->last_name)
            ->latest()
            ->first();

        return view('applicant.dashboard', compact('user', 'record', 'application'));
    }

    /**
     * Track Application Status (detailed view).
     */
    public function trackStatus()
    {
        $user = Auth::user();

        $application = IpApplicant::where('first_name', $user->first_name)
            ->where('last_name', $user->last_name)
            ->latest()
            ->first();

        return view('applicant.applicant_track-status', compact('user', 'application'));
    }

    /**
     * 🟢 Save COC Form Step 1
     */
    public function saveStep1(Request $request)
    {
        $data = $request->validate([
            'province' => 'required|string|max:255',
            'municipality' => 'required|string|max:255',
            'barangay' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|string|max:50',
            'civil_status' => 'required|string|max:50',
            'place_origin' => 'required|string|max:255',
            'spouse_first_name' => 'nullable|string|max:255',
            'spouse_last_name' => 'nullable|string|max:255',
            'purpose' => 'nullable|string|max:255',
            'purpose_others' => 'nullable|string|max:255',
            'height_waiver' => 'nullable|array',
        ]);

        // Convert height_waiver array to JSON for DB
        if (isset($data['height_waiver'])) {
            $data['height_waiver'] = json_encode($data['height_waiver']);
        }

        // Save to ip_applicants table
        $applicant = IpApplicant::create($data);

        // Redirect to Step 2
        return redirect()->route('applicant.coc.step2.show', ['id' => $applicant->id]);
    }

    /**
     * 🟢 Save COC Form Step 2
     */
    public function saveStep2(Request $request)
    {
        $user = Auth::user();

        $application = IpApplicant::where('first_name', $user->first_name)
            ->where('last_name', $user->last_name)
            ->latest()
            ->first();

        if (!$application) {
            return redirect()->back()->with('error', 'Step 1 application not found.');
        }

        $data = $request->validate([
            // Educational Background
            'educational_attainment' => 'nullable|string|max:255',
            'degree_obtained' => 'nullable|string|max:255',

            // Parental Background
            'father_name' => 'nullable|string|max:255',
            'father_ipgroup' => 'nullable|string|max:255',
            'father_origin' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'mother_ipgroup' => 'nullable|string|max:255',
            'mother_origin' => 'nullable|string|max:255',

            // Grandparents
            'father_grandfather_name' => 'nullable|string|max:255',
            'father_grandfather_ipgroup' => 'nullable|string|max:255',
            'father_grandfather_origin' => 'nullable|string|max:255',
            'father_grandmother_name' => 'nullable|string|max:255',
            'father_grandmother_ipgroup' => 'nullable|string|max:255',
            'father_grandmother_origin' => 'nullable|string|max:255',
            'mother_grandfather_name' => 'nullable|string|max:255',
            'mother_grandfather_ipgroup' => 'nullable|string|max:255',
            'mother_grandfather_origin' => 'nullable|string|max:255',
            'mother_grandmother_name' => 'nullable|string|max:255',
            'mother_grandmother_ipgroup' => 'nullable|string|max:255',
            'mother_grandmother_origin' => 'nullable|string|max:255',

            // Land Matter
            'land_matter' => 'nullable|boolean',
            'homestead_no' => 'nullable|string|max:255',
            'lot_no' => 'nullable|string|max:255',
            'issuance_date' => 'nullable|date',
            'area' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',

            // Applicant Pledge
            'applicant_name' => 'nullable|string|max:255',
            'date_accomplishment' => 'nullable|date',
        ]);

        // Update the existing application record
        $application->update($data);

        // Redirect to Step 3
        return redirect()->route('applicant.coc.step3');
    }
}
