<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CocApplication;

class AuditController extends Controller
{
    public function index()
    {
        $applications = CocApplication::with(['applicant', 'approvedBy'])
            ->where('status', 'Approved')
            ->latest()
            ->get();

        return view('admin.audit.index', compact('applications'));
    }

    public function search(Request $request)
    {
        $keyword = $request->input('query');

        $applications = CocApplication::with(['applicant', 'approvedBy'])
            ->where('status', 'Approved')
            ->when($keyword, function ($query, $keyword) {
                $query->whereHas('applicant', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                })
                ->orWhere('step1', 'like', "%{$keyword}%")
                ->orWhereHas('approvedBy', function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%");
                });
            })
            ->latest()
            ->get();

        return response()->json(['data' => $applications]);
    }
}
