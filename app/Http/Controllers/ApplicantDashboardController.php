<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\IpRecord;
use App\Models\IpApplicant;

class ApplicantDashboardController extends Controller
{
    // --- EXISTING METHODS KEPT AS-IS ---
    
    public function dashboard()
    {
        $user = Auth::guard('applicant')->user();
        $fullName = trim($user->first_name . ' ' . $user->last_name);
        $record = IpRecord::where('name', $fullName)->first();
        $application = IpApplicant::where('first_name', $user->first_name)
            ->where('last_name', $user->last_name)
            ->latest()
            ->first();
        $record = $user->record ?? $record;
        $application = $user->application ?? $application;
        return view('applicant.dashboard', compact('user', 'record', 'application'));
    }

    public function profile()
    {
        $user = Auth::guard('applicant')->user();
        return view('applicant.profile', compact('user'));
    }

    public function coc()
    {
        $user = Auth::guard('applicant')->user();
        return view('applicant.coc_application', compact('user'));
    }

    public function showCocForm()
    {
        $user = Auth::guard('applicant')->user();
        return view('applicant.coc_application-form', compact('user'));
    }

    public function submitCoc(Request $request)
    {
        $user = Auth::guard('applicant')->user();
        $request->validate([
            'tribe' => 'required|string|max:255',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        $application = new IpApplicant();
        $application->user_id = $user->id;
        $application->first_name = $user->first_name;
        $application->last_name = $user->last_name;
        $application->tribe = $request->tribe;
        $application->status = 'Pending';
        $application->save();

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('applications', 'public');
                $application->documents()->create([
                    'file_path' => $path,
                ]);
            }
        }

        return redirect()->route('applicant.dashboard')
                         ->with('success', 'Your COC Application has been submitted successfully!');
    }

    public function trackStatus()
    {
        $user = Auth::guard('applicant')->user();
        $application = IpApplicant::where('first_name', $user->first_name)
            ->where('last_name', $user->last_name)
            ->latest()
            ->first();
        $application = $user->application ?? $application;
        return view('applicant.applicant_track-status', compact('user', 'application'));
    }

    // --- NEW METHODS FOR MULTI-STEP COC FORM ---
// Step 1
public function showCocFormStep1()
{
    $user = Auth::guard('applicant')->user();
    return view('applicant.coc.step1', compact('user'));
}

public function saveCocStep1(Request $request)
{
    $user = Auth::guard('applicant')->user();
    $data = $request->validate([
        'province' => 'required|string',
        'municipality' => 'required|string',
        'barangay' => 'required|string',
        'purpose' => 'required|string',
        'height_waiver.*' => 'nullable|string',
        'purpose_others' => 'nullable|string',
    ]);

    session(['coc_step1' => $data]); // save step1 temporarily in session
    return redirect()->route('applicant.coc.step2');
}

// Step 2
public function showCocFormStep2()
{
    $user = Auth::guard('applicant')->user();
    return view('applicant.coc.step2', compact('user'));
}

public function saveCocStep2(Request $request)
{
    $data = $request->validate([
        'first_name' => 'required|string',
        'last_name' => 'required|string',
        'sex' => 'required|string',
        'civil_status' => 'required|string',
        'place_origin' => 'required|string',
    ]);

    session(['coc_step2' => $data]);
    return redirect()->route('applicant.coc.step3');
}

// Step 3
public function showCocFormStep3()
{
    $user = Auth::guard('applicant')->user();
    return view('applicant.coc.step3', compact('user'));
}

public function saveCocStep3(Request $request)
{
    $data = $request->validate([
        'address_province' => 'required|string',
        'address_municipality' => 'required|string',
        'address_barangay' => 'required|string',
        'dob' => 'required|date',
        'ip_group' => 'required|string',
    ]);

    session(['coc_step3' => $data]);
    return redirect()->route('applicant.coc.step4');
}

// Step 4
public function showCocFormStep4()
{
    $user = Auth::guard('applicant')->user();
    return view('applicant.coc.step4', compact('user'));
}

public function saveCocStep4(Request $request)
{
    $data = $request->validate([
        'spouse_first_name' => 'nullable|string',
        'spouse_last_name' => 'nullable|string',
    ]);

    session(['coc_step4' => $data]);
    return redirect()->route('applicant.coc.step5');
}

// Step 5
public function showCocFormStep5()
{
    $user = Auth::guard('applicant')->user();
    return view('applicant.coc.step5', compact('user'));
}

public function saveCocStep5(Request $request)
{
    $data = $request->validate([
        'documents.*' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        'tribe' => 'required|string',
    ]);

    session(['coc_step5' => $data]);

    // Optional: consolidate all session data and save to DB
    $allData = array_merge(
        session('coc_step1', []),
        session('coc_step2', []),
        session('coc_step3', []),
        session('coc_step4', []),
        session('coc_step5', [])
    );

    // Save to IpApplicant
    $user = Auth::guard('applicant')->user();
    $application = new IpApplicant();
    $application->user_id = $user->id;
    foreach ($allData as $key => $value) {
        $application->$key = is_array($value) ? json_encode($value) : $value;
    }
    $application->status = 'Pending';
    $application->save();

    // Save uploaded documents
    if ($request->hasFile('documents')) {
        foreach ($request->file('documents') as $file) {
            $path = $file->store('applications', 'public');
            $application->documents()->create([
                'file_path' => $path,
            ]);
        }
    }

    // Clear session
    session()->forget(['coc_step1','coc_step2','coc_step3','coc_step4','coc_step5']);

    return redirect()->route('applicant.dashboard')->with('success', 'COC Application submitted!');
}
}