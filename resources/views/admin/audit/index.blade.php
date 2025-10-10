
@extends('layouts.admin')


@section('title', 'COC Audit Log')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">COC Audit Log</h2>

    <table class="table table-bordered table-striped">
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
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $app->applicant->name ?? 'N/A' }}</td>
                    <td>{{ $app->applicant->ip_group ?? 'N/A' }}</td>
                    <td>
                        @php
                            $purposeList = $app->step1['purpose'] ?? [];
                            if (is_string($purposeList)) {
                                $purposeList = json_decode($purposeList, true) ?? [];
                            }
                            $purposeText = is_array($purposeList) ? implode(', ', $purposeList) : $purposeList;
                            $purposeOthers = $app->step1['purpose_others'] ?? null;
                        @endphp
                    
                        {{ $purposeOthers ? $purposeOthers : ($purposeText ?: 'N/A') }}
                    </td>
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
