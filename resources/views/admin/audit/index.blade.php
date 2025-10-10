@extends('layouts.admin')
@section('title', 'COC Audit Log')
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
    --primary-green: #3E7B27;
    --primary-green-hover: #2f5f1e;
    --primary-green-light: #f0f7ed;
}

.header {
    margin-bottom: 32px;
}

.header h2 {
    font-size: 28px;
    font-weight: 600;
    color: #222;
    margin: 0;
}

.search-card {
    background: #fff;
    border-radius: 10px;
    padding: 16px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    margin-bottom: 24px;
}

.search-wrapper {
    position: relative;
    width: 100%;
}

.search-wrapper input {
    padding-left: 45px;
    border: 2px solid #e5e5e5;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.search-wrapper input:focus {
    border-color: var(--primary-green);
    box-shadow: 0 0 0 3px rgba(62, 123, 39, 0.1);
    outline: none;
}

.search-icon {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    pointer-events: none;
    font-size: 16px;
}

.custom-table {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
}

.custom-table thead {
    background: var(--primary-green);
}

.custom-table thead th {
    color: white !important;
    font-weight: 600;
    padding: 16px 12px;
    font-size: 14px;
    border: none;
    background: var(--primary-green) !important;
}

.custom-table tbody tr {
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.2s ease;
}

.custom-table tbody tr:hover {
    background: #f8fdf5;
}

.custom-table tbody td {
    padding: 16px 12px;
    vertical-align: middle;
    font-size: 14px;
}

.empty-state {
    text-align: center;
    padding: 48px 20px;
}

.empty-state i {
    font-size: 64px;
    color: #dee2e6;
    margin-bottom: 16px;
}

.empty-state p {
    color: #6c757d;
    font-size: 16px;
    margin: 0;
}

.badge-ip {
    background: var(--primary-green-light);
    color: var(--primary-green);
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
}

@media (max-width: 768px) {
    .custom-table {
        font-size: 12px;
    }
    
    .custom-table thead th,
    .custom-table tbody td {
        padding: 12px 8px;
    }
}
</style>

<div class="main">
    <!-- Header -->
    <div class="header">
        <h2>
            <i class="fas fa-clipboard-list me-2" style="color: var(--primary-green);"></i>
            COC Audit Log
        </h2>
    </div>

    <!-- Search Card -->
    <div class="search-card">
        <div class="search-wrapper">
            <i class="fas fa-search search-icon"></i>
            <input type="text" 
                   id="searchInput" 
                   class="form-control" 
                   placeholder="Search by applicant, IP group, or purpose...">
        </div>
    </div>

    <!-- Table -->
    <div class="custom-table">
        <table class="table mb-0" id="auditTable">
            <thead>
                <tr>
                    <th style="width: 60px;">#</th>
                    <th>Applicant Name</th>
                    <th>IP Group</th>
                    <th>Purpose</th>
                    <th>Approved By</th>
                    <th>Approved Date</th>
                </tr>
            </thead>
            <tbody id="auditBody">
                @forelse ($applications as $index => $app)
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
                        <td>
                            <span class="fw-bold" style="color: var(--primary-green);">
                                {{ $index + 1 }}
                            </span>
                        </td>
                        <td class="fw-semibold">{{ $app->applicant->name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge-ip">{{ ucfirst($ipGroup) }}</span>
                        </td>
                        <td>{{ $purposeText }}</td>
                        <td>{{ $app->approvedBy->name ?? 'N/A' }}</td>
                        <td>
                            <div style="color: var(--primary-green); font-weight: 500;">
                                {{ $app->approved_at ? \Carbon\Carbon::parse($app->approved_at)->format('M d, Y') : 'N/A' }}
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>No audit logs found.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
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
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-search"></i>
                                <p>No results found.</p>
                            </div>
                        </td>
                    </tr>
                `;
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
                
                let approvedDate = 'N/A';
                if (app.approved_at) {
                    const date = new Date(app.approved_at);
                    approvedDate = date.toLocaleDateString('en-US', { 
                        year: 'numeric', 
                        month: 'short', 
                        day: 'numeric' 
                    });
                }
                
                tbody.innerHTML += `
                    <tr>
                        <td>
                            <span class="fw-bold" style="color: var(--primary-green);">
                                ${index + 1}
                            </span>
                        </td>
                        <td class="fw-semibold">${app.applicant?.name ?? 'N/A'}</td>
                        <td>
                            <span class="badge-ip">${ipGroup}</span>
                        </td>
                        <td>${purposes}</td>
                        <td>${app.approved_by_user?.name ?? 'N/A'}</td>
                        <td>
                            <div style="color: var(--primary-green); font-weight: 500;">
                                ${approvedDate}
                            </div>
                        </td>
                    </tr>
                `;
            });
        })
        .catch(error => {
            console.error('Search error:', error);
            let tbody = document.getElementById('auditBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="fas fa-exclamation-triangle"></i>
                            <p>Error loading results. Please try again.</p>
                        </div>
                    </td>
                </tr>
            `;
        });
});
</script>
@endsection
