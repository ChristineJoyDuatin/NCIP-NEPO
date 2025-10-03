<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IpRecord;
use App\Models\User;
use App\Models\IpAccount;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class IpRecordController extends Controller
{
    // -------------------- Listing IP Records --------------------
    public function index(Request $request)
    {
        $query = IpRecord::query();

        // AJAX search endpoint
        if ($request->ajax()) {
            return $this->ajaxSearch($request);
        }

        // Regular filtering for page load
        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(first_name) LIKE ?', ['%' . $search . '%'])
                  ->orWhereRaw('LOWER(last_name) LIKE ?', ['%' . $search . '%'])
                  ->orWhereRaw("LOWER(CONCAT(first_name, ' ', last_name)) LIKE ?", ['%' . $search . '%']);
            });
        }

        if ($request->filled('municipality')) {
            $query->whereRaw('LOWER(municipality) = ?', [strtolower($request->municipality)]);
        }

        if ($request->filled('ip_group')) {
            $query->whereRaw('LOWER(ip_group) = ?', [strtolower($request->ip_group)]);
        }

        // Date filters
        if ($request->filled('month') && $request->filled('year')) {
            $query->whereYear('census_date', $request->year)
                  ->whereMonth('census_date', $request->month);
        } elseif ($request->filled('year')) {
            $query->whereYear('census_date', $request->year);
        }

        $records = $query->paginate(10);
        $municipalities = IpRecord::select('municipality')->distinct()->whereNotNull('municipality')->orderBy('municipality')->pluck('municipality');
        $ipGroups = IpRecord::select('ip_group')->distinct()->whereNotNull('ip_group')->orderBy('ip_group')->pluck('ip_group');

        // Get years for filter dropdown
        $years = IpRecord::selectRaw('YEAR(census_date) as year')
            ->distinct()
            ->whereNotNull('census_date')
            ->orderBy('year', 'desc')
            ->pluck('year');

        return view('admin.ip_records.index', compact('records', 'municipalities', 'ipGroups', 'years'));
    }

    // -------------------- AJAX Search --------------------
    private function ajaxSearch(Request $request)
    {
        $query = IpRecord::query();

        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(first_name) LIKE ?', ['%' . $search . '%'])
                  ->orWhereRaw('LOWER(last_name) LIKE ?', ['%' . $search . '%'])
                  ->orWhereRaw("LOWER(CONCAT(first_name, ' ', last_name)) LIKE ?", ['%' . $search . '%'])
                  ->orWhereRaw('LOWER(barangay) LIKE ?', ['%' . $search . '%'])
                  ->orWhereRaw('LOWER(municipality) LIKE ?', ['%' . $search . '%'])
                  ->orWhereRaw('LOWER(ip_group) LIKE ?', ['%' . $search . '%']);
            });
        }

        if ($request->filled('municipality')) {
            $query->whereRaw('LOWER(municipality) = ?', [strtolower($request->municipality)]);
        }

        if ($request->filled('ip_group')) {
            $query->whereRaw('LOWER(ip_group) = ?', [strtolower($request->ip_group)]);
        }

        // Date filters for AJAX
        if ($request->filled('month') && $request->filled('year')) {
            $query->whereYear('census_date', $request->year)
                  ->whereMonth('census_date', $request->month);
        } elseif ($request->filled('year')) {
            $query->whereYear('census_date', $request->year);
        }

        $records = $query->paginate(10);

        return view('admin.ip_records.partials.table', compact('records'))->render();
    }

    // ... (rest of your existing methods remain the same)

    // -------------------- Download CSV --------------------
    public function download(Request $request)
    {
        $query = IpRecord::query();

        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(first_name) LIKE ?', ['%' . $search . '%'])
                  ->orWhereRaw('LOWER(last_name) LIKE ?', ['%' . $search . '%'])
                  ->orWhereRaw("LOWER(CONCAT(first_name, ' ', last_name)) LIKE ?", ['%' . $search . '%']);
            });
        }

        if ($request->filled('municipality')) {
            $query->whereRaw('LOWER(municipality) = ?', [strtolower($request->municipality)]);
        }

        if ($request->filled('ip_group')) {
            $query->whereRaw('LOWER(ip_group) = ?', [strtolower($request->ip_group)]);
        }

        // Date filters for download
        if ($request->filled('month') && $request->filled('year')) {
            $query->whereYear('census_date', $request->year)
                  ->whereMonth('census_date', $request->month);
        } elseif ($request->filled('year')) {
            $query->whereYear('census_date', $request->year);
        }

        $records = $query->get();

        $filename = "ip_records_export.csv";
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($records) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'First Name', 'Last Name', 'Sex', 'IP Group',
                'Birth Date', 'Origin Province', 'Origin Municipality', 'Origin Barangay',
                'Province', 'Municipality', 'Barangay', 'Census Date',
                'Civil Status', 'Religion', 'NCIP Number', 'Occupation',
                'Income', 'PWD', 'Educational Level', 'Degree'
            ]);

            foreach ($records as $row) {
                fputcsv($file, [
                    $row->first_name,
                    $row->last_name,
                    $row->sex,
                    $row->ip_group,
                    $row->birth_date,
                    $row->origin_province,
                    $row->origin_municipality,
                    $row->origin_barangay,
                    $row->province,
                    $row->municipality,
                    $row->barangay,
                    $row->census_date,
                    $row->civil_status,
                    $row->religion,
                    $row->ncip_number,
                    $row->occupation,
                    $row->income,
                    $row->pwd,
                    $row->educational_level,
                    $row->degree
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    // ... (rest of your existing methods remain the same)
}
