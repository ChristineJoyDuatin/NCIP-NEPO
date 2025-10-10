@extends('layouts.admin')

@section('title', 'COC Audit Log')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">COC Audit Log</h2>

    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="🔍 Search by applicant, IP group, or purpose...">
    </div>

    <table class="table table-bordered table-striped align-middle" id="auditTable">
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
        <tbody id="auditBody">
            @foreach ($applications as $index => $app)
                @php
                    $step1 = is_array($app->step1)
                        ? $app->step1
                        : (json_decode($app->step1, true) ?? []);
                    $ipGroup = $step1['ip_group'] ?? 'N/A';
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
                    <td>{{ $app->approved_at ? \Carbon\Carbon::parse($app->approved_at)->format('F d, Y h:i A') : 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- AJAX Search --}}
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let query = this.value;

    fetch(`{{ route('admin.audit.trail.search') }}?query=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(res => {
            let tbody = document.getElementById('auditBody');
            tbody.innerHTML = '';

            if (res.data.length === 0) {
                tbody.innerHTML = `<tr><td colspan="6" class="text-center">No results found.</td></tr>`;
                return;
            }

            res.data.forEach((app, index) => {
                let step1 = {};
                try {
                    step1 = typeof app.step1 === 'string' ? JSON.parse(app.step1) : app.step1;
                } catch (e) {}

                let ipGroup = step1?.ip_group ?? 'N/A';
                let purposes = Array.isArray(step1?.purpose) ? step1.purpose.join(', ') : step1?.purpose ?? 'N/A';
                if (step1?.purpose_others) purposes = step1.purpose_others;

                tbody.innerHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${app.applicant?.name ?? 'N/A'}</td>
                        <td>${ipGroup}</td>
                        <td>${purposes}</td>
                        <td>${app.approved_by_user?.name ?? 'N/A'}</td>
                        <td>${app.approved_at ? new Date(app.approved_at).toLocaleString() : 'N/A'}</td>
                    </tr>
                `;
            });
        });
});
</script>
@endsection
