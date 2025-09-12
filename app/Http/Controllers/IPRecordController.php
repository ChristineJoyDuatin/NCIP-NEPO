<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IPRecord;
use App\Models\User; // ✅ idagdag para sa accounts
use Illuminate\Support\Facades\Response;

class IPRecordController extends Controller
{
    public function index(Request $request)
    {
        $query = IPRecord::where('is_archived', false);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('municipality')) {
            $query->where('municipality', $request->municipality);
        }

        if ($request->filled('ip_group')) {
            $query->where('ip_group', $request->ip_group);
        }

        $records = $query->paginate(10);
        $municipalities = IPRecord::select('municipality')->distinct()->whereNotNull('municipality')->orderBy('municipality')->pluck('municipality');
        $ipGroups = IPRecord::select('ip_group')->distinct()->whereNotNull('ip_group')->orderBy('ip_group')->pluck('ip_group');

        return view('admin.ip_records.index', compact('records', 'municipalities', 'ipGroups'));
    }

    public function archive()
    {
        // 📌 Archived IP Records
        $records = IPRecord::where('is_archived', true)->paginate(10);

        // 📌 Archived Accounts (Soft Deleted Users)
        $accounts = User::onlyTrashed()->paginate(10);

        return view('admin.ip_records.archive', compact('records', 'accounts'));
    }

    public function restore($id)
    {
        $record = IPRecord::findOrFail($id);
        $record->is_archived = false;
        $record->save();

        return redirect()->route('ip_records.archive')->with('success', 'IP Record restored successfully.');
    }

    public function create()
    {
        return view('admin.ip_records.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|string|max:10',
            'ip_group' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'origin_province' => 'nullable|string|max:100',
            'origin_municipality' => 'nullable|string|max:100',
            'origin_barangay' => 'nullable|string|max:100',
            'census_date' => 'required|date',
            'province' => 'required|string|max:100',
            'municipality' => 'required|string|max:100',
            'barangay' => 'required|string|max:100',
            'civil_status' => 'required|string|max:50',
            'religion' => 'required|string|max:100',
            'ncip_number' => 'required|string|max:100',
            'occupation' => 'required|string|max:100',
            'income' => 'nullable|string|max:100',
            'pwd' => 'nullable|string|max:100',
            'educational_level' => 'required|string|max:50',
            'degree' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $validated['image'] = $request->file('image')->storeAs('uploads/images', $filename, 'public');
        }

        $validated['is_archived'] = false;

        IPRecord::create($validated);

        return redirect()->route('ip_records.index')->with('success', 'IP Record added successfully.');
    }

    public function show($id)
    {
        $record = IPRecord::findOrFail($id);
        return view('admin.ip_records.show', compact('record'));
    }

    public function edit($id)
    {
        $record = IPRecord::findOrFail($id);
        return view('admin.ip_records.edit', compact('record'));
    }

    public function update(Request $request, $id)
    {
        $record = IPRecord::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'sex' => 'required|string|max:10',
            'ip_group' => 'required|string|max:100',
            'birth_date' => 'required|date',
            'origin_province' => 'required|string|max:100',
            'origin_municipality' => 'required|string|max:100',
            'origin_barangay' => 'required|string|max:100',
            'census_date' => 'required|date',
            'province' => 'required|string|max:100',
            'municipality' => 'required|string|max:100',
            'barangay' => 'required|string|max:100',
            'civil_status' => 'required|string|max:50',
            'religion' => 'required|string|max:100',
            'ncip_number' => 'required|string|max:100',
            'occupation' => 'required|string|max:100',
            'income' => 'nullable|string|max:100',
            'pwd' => 'nullable|string|max:100',
            'educational_level' => 'required|string|max:50',
            'degree' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . $request->file('image')->getClientOriginalName();
            $validated['image'] = $request->file('image')->storeAs('uploads/images', $filename, 'public');
        }

        $record->update($validated);

        return redirect()->route('ip_records.index')->with('success', 'IP Record updated successfully.');
    }

    public function destroy($id)
    {
        $record = IPRecord::findOrFail($id);
        $record->is_archived = true;
        $record->save();

        return redirect()->route('ip_records.index')->with('success', 'IP Record moved to archive.');
    }

    public function download(Request $request)
    {
        $query = IPRecord::where('is_archived', false);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('municipality')) {
            $query->where('municipality', $request->municipality);
        }

        if ($request->filled('ip_group')) {
            $query->where('ip_group', $request->ip_group);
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

    public function transaction($id)
    {
        $record = IPRecord::findOrFail($id);
        return view('admin.ip_records.transaction', compact('record'));
    }
}
