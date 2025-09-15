<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CocApplication;

class StaffController extends Controller
{
    // Dashboard
    public function index()
    {
        return view('staff.dashboard');
    }

    // Staff Profile
    public function profile()
    {
        return view('staff.profile');
    }

    // Review Applications
    public function review()
    {
        $underReview = CocApplication::where('status', 'Under Review')
    ->with('user') // eager load para maiwasan N+1
    ->orderBy('created_at', 'desc')
    ->get();

$approved = CocApplication::where('status', 'Approved')
    ->with('user')
    ->orderBy('created_at', 'desc')
    ->get();

$returned = CocApplication::where('status', 'Returned')
    ->with('user')
    ->orderBy('created_at', 'desc')
    ->get();


        return view('staff.review', compact('underReview', 'approved', 'returned'));
    }

    // Show single application
    public function show($id)
    {
        // Use 'user' relationship
        $application = CocApplication::with('user')->findOrFail($id);

        return view('staff.show', compact('application'));
    }

    // Approve application
    public function approve($id)
    {
        $application = CocApplication::findOrFail($id);
        $application->status = 'Approved';
        $application->save();

        return redirect()->route('staff.review')->with('success', 'Application approved successfully.');
    }

    // Return application
    public function return($id, Request $request)
    {
        $application = CocApplication::findOrFail($id);
        $application->status = 'Returned';
        $application->remarks = $request->input('remarks', 'No remarks provided');
        $application->save();

        return redirect()->route('staff.review')->with('success', 'Application returned successfully.');
    }
    
}
