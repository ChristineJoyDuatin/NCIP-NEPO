<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\IpRecord;
use App\Models\IpApplicant;
use App\Models\CocApplication;
use App\Models\IpAncestor;

class ApplicantDashboardController extends Controller
{
    // ===========================
    // Dashboard & Profile Methods
    // ===========================
    public function dashboard()
    {
        $user = Auth::guard('applicant')->user();
        $fullName = trim($user->first_name . ' ' . $user->last_name);

        $record = IpRecord::where('name', $fullName)->first();
        $application = CocApplication::where('user_id', $user->id)->latest()->first();

        return view('applicant.dashboard', compact('user', 'record', 'application'));
    }

  public function profile()
{
    $user = Auth::guard('applicant')->user();
    $application = CocApplication::where('user_id', $user->id)->latest()->first();

    return view('applicant.profile', compact('user', 'application'));
}
public function cocApplication()
{
    $user = Auth::guard('applicant')->user();
    $application = CocApplication::where('user_id', $user->id)->latest()->first();

    return view('applicant.coc_application', compact('user', 'application'));
}


    // ===========================
    // Multi-Step COC Form Methods
    // ===========================
public function coc()
{
    $user = Auth::guard('applicant')->user();
    $application = CocApplication::where('user_id', $user->id)->latest()->first();

    if (!$application) {
        // Walang application pa → simulan sa overview page
        return view('applicant.coc_application', compact('user', 'application'));
    }

    // Kung may application na
    if ($application->status === 'Draft') {
        // Kung nasa draft pa, ipagpatuloy sa Step 1
        return $this->showCocFormStep1();
    }

    // Kung submitted na (Pending / Under Review / Approved / Rejected) 
    return redirect()->route('applicant.track-status');
}


    // ----- Step 1 -----
    public function showCocFormStep1()
    {
        $user = Auth::guard('applicant')->user();
        $step1 = session('coc_step1', []);
        return view('applicant.coc.step1', compact('user', 'step1'));
    }

    public function saveCocStep1(Request $request)
    {
            $data = $request->validate([
        'province' => 'required|string',
        'municipality' => 'required|string',
        'barangay' => 'required|string',
        'purpose' => 'required|array',
        'purpose.*' => 'string',
        'purpose_others' => 'nullable|string',

        'first_name' => 'required|string|max:255',
        'last_name'  => 'required|string|max:255',
        'sex' => 'required|string|max:10',
        'civil_status' => 'required|string|max:50',
        'place_origin' => 'required|string|max:255',
        'ip_group'     => 'required|string|max:255',

        'spouse_first_name' => 'nullable|string|max:255',
        'spouse_last_name'  => 'nullable|string|max:255',

        'province_name' => 'nullable|string',
        'municipality_name' => 'nullable|string',
        'barangay_name' => 'nullable|string',
    ]);


        session(['coc_step1' => $data]);

        return redirect()->route('applicant.coc.step2');
    }

    // ----- Step 2 -----
    public function showCocFormStep2()
    {
        $user = Auth::guard('applicant')->user();
        $step2 = session('coc_step2', []);
        return view('applicant.coc.step2', compact('user', 'step2'));
    }

    public function saveCocStep2(Request $request)
    {
        $data = $request->validate([
            'educational_attainment' => 'nullable|string|max:255',
            'degree_obtained'        => 'nullable|string|max:255',

            // Parents
            'father_name'     => 'nullable|string|max:255',
            'father_ipgroup'  => 'nullable|string|max:255',
            'father_origin'   => 'nullable|string|max:255',
            'mother_name'     => 'nullable|string|max:255',
            'mother_ipgroup'  => 'nullable|string|max:255',
            'mother_origin'   => 'nullable|string|max:255',

            // Paternal Grandparents
            'father_grandfather_name'    => 'nullable|string|max:255',
            'father_grandfather_ipgroup' => 'nullable|string|max:255',
            'father_grandfather_origin'  => 'nullable|string|max:255',
            'father_grandmother_name'    => 'nullable|string|max:255',
            'father_grandmother_ipgroup' => 'nullable|string|max:255',
            'father_grandmother_origin'  => 'nullable|string|max:255',

            // Maternal Grandparents
            'mother_grandfather_name'    => 'nullable|string|max:255',
            'mother_grandfather_ipgroup' => 'nullable|string|max:255',
            'mother_grandfather_origin'  => 'nullable|string|max:255',
            'mother_grandmother_name'    => 'nullable|string|max:255',
            'mother_grandmother_ipgroup' => 'nullable|string|max:255',
            'mother_grandmother_origin'  => 'nullable|string|max:255',

            // Land matter
            'land_matter'    => 'nullable|boolean',
            'homestead_no'   => 'nullable|string|max:255',
            'lot_no'         => 'nullable|string|max:255',
            'issuance_date'  => 'nullable|string|max:255',
            'area'           => 'nullable|string|max:255',
            'location'       => 'nullable|string|max:255',

            // Pledge
            'applicant_name'      => 'nullable|string|max:255',
            'date_accomplishment' => 'nullable|date',
        ]);

        $data['land_matter'] = $request->has('land_matter');
        session(['coc_step2' => $data]);

        return redirect()->route('applicant.coc.step3');
    }

    // ----- Step 3 -----
    public function showCocFormStep3()
    {
        $user = Auth::guard('applicant')->user();
        $step1 = session('coc_step1', []);
        $step2 = session('coc_step2', []);
        $step3 = session('coc_step3', []);

        // Split names from step2
        [$fatherFirst, $fatherLast] = $this->splitName($step2['father_name'] ?? '');
        [$gfFirst, $gfLast] = $this->splitName($step2['father_grandfather_name'] ?? '');
        [$gmFirst, $gmLast] = $this->splitName($step2['father_grandmother_name'] ?? '');

        $prefill = [
            // Applicant
            'applicant_first_name' => $step3['applicant_first_name'] ?? ($step1['first_name'] ?? $user->first_name ?? ''),
            'applicant_last_name'  => $step3['applicant_last_name'] ?? ($step1['last_name'] ?? $user->last_name ?? ''),
            'applicant_origin'     => $step3['applicant_origin'] ?? ($step1['place_origin'] ?? ''),
            'applicant_ipgroup' => $step3['applicant_ipgroup'] ?? ($step1['ip_group'] ?? ''),

            // Present Address
            'province'    => $step3['province'] ?? ($step1['province_name'] ?? $step1['province'] ?? ''),
            'municipality'=> $step3['municipality'] ?? ($step1['municipality_name'] ?? $step1['municipality'] ?? ''),
            'barangay'    => $step3['barangay'] ?? ($step1['barangay_name'] ?? $step1['barangay'] ?? ''),

            // Father side
            'father_first_name' => $step3['father_first_name'] ?? $fatherFirst,
            'father_last_name'  => $step3['father_last_name'] ?? $fatherLast,
            'father_origin'     => $step3['father_origin'] ?? ($step2['father_origin'] ?? ''),
            'father_ipgroup'    => $step3['father_ipgroup'] ?? ($step2['father_ipgroup'] ?? ''),

            'grandfather_first_name' => $step3['grandfather_first_name'] ?? $gfFirst,
            'grandfather_last_name'  => $step3['grandfather_last_name'] ?? $gfLast,
            'grandfather_origin'     => $step3['grandfather_origin'] ?? ($step2['father_grandfather_origin'] ?? ''),
            'grandfather_ipgroup'    => $step3['grandfather_ipgroup'] ?? ($step2['father_grandfather_ipgroup'] ?? ''),

            'grandmother_first_name' => $step3['grandmother_first_name'] ?? $gmFirst,
            'grandmother_last_name'  => $step3['grandmother_last_name'] ?? $gmLast,
            'grandmother_origin'     => $step3['grandmother_origin'] ?? ($step2['father_grandmother_origin'] ?? ''),
            'grandmother_ipgroup'    => $step3['grandmother_ipgroup'] ?? ($step2['father_grandmother_ipgroup'] ?? ''),
        ];

        $step3 = array_merge($prefill, $step3);

        return view('applicant.coc.step3', compact('user', 'step3', 'step1'));
    }

    public function saveCocStep3(Request $request)
    {
        $data = $request->validate([
            'applicant_first_name' => 'nullable|string|max:255',
            'applicant_last_name'  => 'nullable|string|max:255',
            'applicant_origin'     => 'nullable|string|max:255',
            'applicant_ipgroup'    => 'nullable|string|max:255',
            'province'             => 'nullable|string|max:255',
            'municipality'         => 'nullable|string|max:255',
            'barangay'             => 'nullable|string|max:255',

            // ancestors
            'father_first_name' => 'nullable|string|max:255',
            'father_last_name'  => 'nullable|string|max:255',
            'father_origin'     => 'nullable|string|max:255',
            'father_ipgroup'    => 'nullable|string|max:255',

            'grandfather_first_name' => 'nullable|string|max:255',
            'grandfather_last_name'  => 'nullable|string|max:255',
            'grandfather_origin'     => 'nullable|string|max:255',
            'grandfather_ipgroup'    => 'nullable|string|max:255',

            'grandmother_first_name' => 'nullable|string|max:255',
            'grandmother_last_name'  => 'nullable|string|max:255',
            'grandmother_origin'     => 'nullable|string|max:255',
            'grandmother_ipgroup'    => 'nullable|string|max:255',

            'great_grandfather_first_name' => 'nullable|string|max:255',
            'great_grandfather_last_name'  => 'nullable|string|max:255',
            'great_grandfather_origin'     => 'nullable|string|max:255',
            'great_grandfather_ipgroup'    => 'nullable|string|max:255',

            'great_grandmother_first_name' => 'nullable|string|max:255',
            'great_grandmother_last_name'  => 'nullable|string|max:255',
            'great_grandmother_origin'     => 'nullable|string|max:255',
            'great_grandmother_ipgroup'    => 'nullable|string|max:255',
        ]);

        session(['coc_step3' => $data]);

        return redirect()->route('applicant.coc.step4')
            ->with('success', 'Step 3 saved successfully.');
    }

    // ----- Step 4 -----
    public function showCocFormStep4()
    {
        $user = Auth::guard('applicant')->user();
        $step2 = session('coc_step2', []);
        $step4 = session('coc_step4', []);

        [$motherFirst, $motherLast] = $this->splitName($step2['mother_name'] ?? '');
        [$mgfFirst, $mgfLast] = $this->splitName($step2['mother_grandfather_name'] ?? '');
        [$mgmFirst, $mgmLast] = $this->splitName($step2['mother_grandmother_name'] ?? '');

        $prefill = [
            'mother_first_name' => $step4['mother_first_name'] ?? $motherFirst,
            'mother_last_name'  => $step4['mother_last_name'] ?? $motherLast,
            'mother_origin'     => $step4['mother_origin'] ?? ($step2['mother_origin'] ?? ''),
            'mother_ipgroup'    => $step4['mother_ipgroup'] ?? ($step2['mother_ipgroup'] ?? ''),

            'grandfather_first_name' => $step4['grandfather_first_name'] ?? $mgfFirst,
            'grandfather_last_name'  => $step4['grandfather_last_name'] ?? $mgfLast,
            'grandfather_origin'     => $step4['grandfather_origin'] ?? ($step2['mother_grandfather_origin'] ?? ''),
            'grandfather_ipgroup'    => $step4['grandfather_ipgroup'] ?? ($step2['mother_grandfather_ipgroup'] ?? ''),

            'grandmother_first_name' => $step4['grandmother_first_name'] ?? $mgmFirst,
            'grandmother_last_name'  => $step4['grandmother_last_name'] ?? $mgmLast,
            'grandmother_origin'     => $step4['grandmother_origin'] ?? ($step2['mother_grandmother_origin'] ?? ''),
            'grandmother_ipgroup'    => $step4['grandmother_ipgroup'] ?? ($step2['mother_grandmother_ipgroup'] ?? ''),
        ];

        $step4 = array_merge($prefill, $step4);

        return view('applicant.coc.step4', compact('user', 'step4'));
    }

    public function saveCocStep4(Request $request)
    {
        $data = $request->validate([
            'mother_first_name' => 'nullable|string|max:255',
            'mother_last_name'  => 'nullable|string|max:255',
            'mother_origin'     => 'nullable|string|max:255',
            'mother_ipgroup'    => 'nullable|string|max:255',

            'grandfather_first_name' => 'nullable|string|max:255',
            'grandfather_last_name'  => 'nullable|string|max:255',
            'grandfather_origin'     => 'nullable|string|max:255',
            'grandfather_ipgroup'    => 'nullable|string|max:255',

            'grandmother_first_name' => 'nullable|string|max:255',
            'grandmother_last_name'  => 'nullable|string|max:255',
            'grandmother_origin'     => 'nullable|string|max:255',
            'grandmother_ipgroup'    => 'nullable|string|max:255',

            'great_grandfather_first_name' => 'nullable|string|max:255',
            'great_grandfather_last_name'  => 'nullable|string|max:255',
            'great_grandfather_origin'     => 'nullable|string|max:255',
            'great_grandfather_ipgroup'    => 'nullable|string|max:255',

            'great_grandmother_first_name' => 'nullable|string|max:255',
            'great_grandmother_last_name'  => 'nullable|string|max:255',
            'great_grandmother_origin'     => 'nullable|string|max:255',
            'great_grandmother_ipgroup'    => 'nullable|string|max:255',

            'applicant_name'      => 'nullable|string|max:255',
            'date_accomplishment' => 'nullable|date',
        ]);

        session(['coc_step4' => $data]);

        return redirect()->route('applicant.coc.step5')
            ->with('success', 'Step 4 saved successfully.');
    }

    // ----- Step 5 -----
    public function showCocFormStep5()
    {
        $user = Auth::guard('applicant')->user();

        $step1 = session('coc_step1', []);
        $step2 = session('coc_step2', []);
        $step3 = session('coc_step3', []);
        $step4 = session('coc_step4', []);

        $allData = array_merge($step1, $step2, $step3, $step4);
        return view('applicant.coc.step5', compact('user', 'allData'));
    }

    public function saveCocStep5(Request $request)
    {
        $user = Auth::guard('applicant')->user();

        $request->validate([
            'applicant_picture' => 'nullable|file|mimes:jpg,png,jpeg|max:2048',
            'signature' => 'nullable|file|mimes:jpg,png,jpeg|max:2048',
            'tribal_certificate' => 'nullable|file|mimes:jpg,png,jpeg|max:2048',
        ]);

        $step1 = session('coc_step1', []);
        $step2 = session('coc_step2', []);
        $step3 = session('coc_step3', []);
        $step4 = session('coc_step4', []);

        $application = new CocApplication();
        $application->user_id = $user->id;
        $application->step1 = json_encode($step1);
        $application->step2 = json_encode($step2);
        $application->step3 = json_encode($step3);
        $application->step4 = json_encode($step4);

        if ($request->hasFile('applicant_picture')) {
            $application->applicant_picture = $request->file('applicant_picture')->store('applications', 'public');
        }
        if ($request->hasFile('signature')) {
            $application->signature = $request->file('signature')->store('applications', 'public');
        }
        if ($request->hasFile('tribal_certificate')) {
            $application->tribal_certificate = $request->file('tribal_certificate')->store('applications', 'public');
        }

        $application->tribe = $request->tribe;
        $application->status = 'Pending';
        $application->save();

        session()->forget(['coc_step1','coc_step2','coc_step3','coc_step4']);

        return redirect()->route('applicant.coc.preview', $application->id)
            ->with('success', 'COC Application saved successfully! Pending staff review.');
    }

    // ----- Preview (Step 6) -----
    public function previewCoc($id)
    {
        $application = CocApplication::findOrFail($id);

        $step1 = json_decode($application->step1, true) ?? [];
        $step2 = json_decode($application->step2, true) ?? [];
        $step3 = json_decode($application->step3, true) ?? [];
        $step4 = json_decode($application->step4, true) ?? [];

        return view('applicant.coc.preview', compact(
            'application',
            'step1',
            'step2',
            'step3',
            'step4'
        ));
    }

    // ----- Final Submission -----
public function submitCoc(Request $request, $id)
{
    $user = Auth::guard('applicant')->user();
    $application = CocApplication::where('id', $id)
                                 ->where('user_id', $user->id)
                                 ->firstOrFail();

    // Diretso na sa Under Review (initial status after submission)
    $application->status = 'Under Review';
    $application->submitted_at = now();
    $application->save();

    return redirect()->route('applicant.dashboard')
        ->with('success', 'Your COC application has been submitted and is now under staff review.');
}

    // ===========================
    // Helper
    // ===========================
    private function splitName($fullName)
    {
        $parts = preg_split('/\s+/', trim($fullName));
        $first = $parts[0] ?? '';
        $last = isset($parts[1]) ? implode(' ', array_slice($parts, 1)) : '';
        return [$first, $last];
    }

public function trackStatus()
{
    $user = auth()->user();

    // Get the latest COC application of the user
    $application = CocApplication::where('user_id', $user->id)
        ->latest()
        ->first();

    return view('applicant.track_status', compact('user', 'application'));
}

public function resubmit($step)
{
    $user = auth()->user();
    $application = $user->applications()->latest()->first();

    // You can check if $step matches the returned step and redirect to the proper form/page
    return view('applicant.application.resubmit', compact('application', 'step'));
}

}
