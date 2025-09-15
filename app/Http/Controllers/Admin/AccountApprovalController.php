<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicantRegistration;
use App\Models\IpAccount;
use App\Models\User;
use App\Models\IPRecord;
use Illuminate\Http\Request;

class AccountApprovalController extends Controller
{

    public function index(Request $request)
    {
        $query = ApplicantRegistration::where('status', 'pending');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('contact', 'LIKE', "%{$search}%");
            });
        }

        $pendingAccounts = $query->get();

        $pendingAccounts->transform(function ($account) {
            $expectedName = strtolower($account->first_name . ' ' . $account->last_name);
            $extractedName = strtolower($account->name ?? '');
            $nameMatch = stripos($extractedName, $expectedName) !== false;
            $birthDateMatch = !empty($account->birth_date);
            $account->ocr_match = ($nameMatch && $birthDateMatch) ? 'Match' : 'Mismatch';
            return $account;
        });

        return view('admin.applicants.pending_accounts', compact('pendingAccounts'));
    }

    public function approve($id)
    {
        $applicant = ApplicantRegistration::findOrFail($id);

        IpAccount::updateOrCreate(
            ['email' => $applicant->email],
            [
                'first_name'        => $applicant->first_name,
                'last_name'         => $applicant->last_name,
                'name'              => $applicant->first_name . ' ' . $applicant->last_name,
                'contact'           => $applicant->contact,
                'address'           => $applicant->address,
                'province_code'     => $applicant->province_code,
                'province_name'     => $applicant->province_name,
                'municipality_code' => $applicant->municipality_code,
                'municipality_name' => $applicant->municipality_name,
                'barangay_code'     => $applicant->barangay_code,
                'barangay_name'     => $applicant->barangay_name,
                'tribe'             => $applicant->tribe,
                'leader'            => $applicant->leader,
                'password'          => $applicant->password,
                'status'            => 'active',
                'document_path'     => $applicant->document_path ?? null,
                'document_text'     => $applicant->document_text ?? null,
            ]
        );

        $applicant->status = 'approved';
        $applicant->save();

        return redirect()->route('admin.applicants.pending')
                         ->with('success', 'Account approved and moved to IP Accounts.');
    }

    public function decline($id)
    {
        $applicant = ApplicantRegistration::findOrFail($id);
        $applicant->status = 'declined';
        $applicant->save();

        return redirect()->route('admin.applicants.pending')
                         ->with('error', 'Account declined successfully.');
    }

    public function approvedAccounts(Request $request)
    {
        $query = IpAccount::where('status', 'active');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                  ->orWhere('last_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('contact', 'LIKE', "%{$search}%");
            });
        }

        $approvedUsers = $query->paginate(10);

        return view('admin.applicants.accounts', compact('approvedUsers'));
    }

    public function view($id)
    {
        $applicant = ApplicantRegistration::findOrFail($id);
        return view('admin.applicants.view', compact('applicant'));
    }

    public function viewDocument($id)
    {
        $applicant = ApplicantRegistration::findOrFail($id);

        if (!$applicant->document_path || !file_exists(storage_path('app/public/' . $applicant->document_path))) {
            abort(404, 'Document not found.');
        }

        $extension = strtolower(pathinfo($applicant->document_path, PATHINFO_EXTENSION));

        return view('admin.applicants.view-document', compact('applicant', 'extension'));
    }

    public function archive($id)
    {
        $account = IpAccount::findOrFail($id);
        $account->delete(); // Soft delete sets deleted_at
        return redirect()->route('admin.applicants.accounts')
                         ->with('success', 'Account archived successfully.');
    }

    public function restore($id)
    {
        $account = IpAccount::onlyTrashed()->findOrFail($id);
        $account->restore();
        return redirect()->route('admin.archive.accounts')
                         ->with('success', 'Account restored successfully.');
    }

    public function archivedAccounts()
    {
        $staffAdminAccounts = User::onlyTrashed()
            ->whereIn('role', ['admin', 'staff'])
            ->paginate(10, ['*'], 'staffAdminPage');

        $ipAccounts = IpAccount::onlyTrashed()
            ->paginate(10, ['*'], 'ipPage');

        $records = IPRecord::onlyTrashed()->paginate(10, ['*'], 'recordsPage');

        return view('admin.archive.index', compact('staffAdminAccounts', 'ipAccounts', 'records'));
    }
}
