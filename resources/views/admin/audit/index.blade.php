@extends('layouts.admin')

@section('title', 'COC Audit Log')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">COC Audit Log</h2>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Applicant Name</th>
                <th>IP Group</th>
                <th>Purpose</th>
                <th>Approved By</th>
                <th>Approved Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($applications as $index => $app)
                @php
                    // Decode step1 in case it's a JSON string
                    $step1 = is_array($app->step1)
                        ? $app->step1
                        : (json_decode($app->step1, true) ?? []);

                    // Extract IP Group
                    $ipGroup = $step1['ip_group'] ?? 'N/A';

                    // Extract Purpose (may be array or string)
                    $purposeList = $step1['purpose'] ?? [];
                    if (is_string($purposeList)) {
                        $decoded = json_decode($purposeList, true);
                        $purposeList = is_array($decoded) ? $decoded : [$purposeList];
                    }
                    $purposeOthers = $step1['purpose_others'] ?? null;
                    $purposeText = !empty($purposeOthers)
                        ? $purposeOthers
                        : (!empty($purposeList) ? implode(', ', $purposeList) : 'N/A');
                @endphp

                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $app->applicant->name ?? 'N/A' }}</td>
                    <td>{{ ucfirst($ipGroup) }}</td>
                    <td>{{ $purposeText }}</td>
                    <td>{{ $app->approvedBy->name ?? 'N/A' }}</td>
                    <td>
                        {{ $app->approved_at
                            ? \Carbon\Carbon::parse($app->approved_at)->format('F d, Y h:i A')
                            : 'N/A' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No approved applications found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
