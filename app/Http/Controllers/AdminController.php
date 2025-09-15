<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IPRecord;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $totalUsers = \App\Models\User::count();
        $totalIPRecords = IPRecord::count();
        $totalCOC = IPRecord::where('status', 'COC Issued')->count();
        $totalPending = IPRecord::where('status', 'Pending')->count();
        $monthlyApplications = IPRecord::selectRaw('tribe, COUNT(*) as count')
            ->groupBy('tribe')
            ->get();

        return view('dashboard', compact(
            'totalUsers',
            'totalIPRecords',
            'totalCOC',
            'totalPending',
            'monthlyApplications'
        ));
    }

    // ✅ View Applicant Document
    public function viewDocument($id)
    {
        $applicant = IPRecord::findOrFail($id);

        // Check if document exists
        if (!$applicant->document || !Storage::disk('public')->exists($applicant->document)) {
            abort(404, 'Document not found.');
        }

        // Pass applicant to the view
        return view('admin.applicants.document', compact('applicant'));
    }
}
