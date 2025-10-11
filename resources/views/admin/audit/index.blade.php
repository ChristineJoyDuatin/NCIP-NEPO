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

.pagination-wrapper {
    margin-top: 24px;
}

/* Bootstrap Pagination Customization */
.pagination {
    gap: 4px;
}

.pagination .page-link {
    border: 1px solid #e0e0e0;
    color: var(--primary-green);
    border-radius: 6px;
    font-size: 14px;
    padding: 8px 12px;
    transition: all 0.2s ease;
}

.pagination .page-link:hover {
    background: var(--primary-green-light);
    color: var(--primary-green);
    border-color: var(--primary-green);
}

.pagination .page-item.active .page-link {
    background: var(--primary-green);
    border-color: var(--primary-green);
    color: white;
}

.pagination .page-item.disabled .page-link {
    color: #ccc;
    cursor: not-allowed;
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
                                {{ $app->approved_at ? date('M d, Y', strtotime($app->approved_at)) : 'N/A' }}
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

    <!-- Pagination -->
    <div class="pagination-wrapper" id="paginationWrapper">
        @if($applications && $applications->count() > 0)
            @if(method_exists($applications, 'links'))
                {{ $applications->links('pagination::bootstrap-4') }}
            @endif
        @endif
    </div>
</div>

{{-- 
CONTROLLER CODE - Copy paste this in your AuditController@index method:

$applications = CocApplication::where('status', 'Approved')
    ->with(['applicant', 'approvedBy'])
    ->orderBy('created_at', 'desc')
    ->paginate(10); // 10 items per page

return view('admin.audit.index', compact('applications'));
--}}

{{-- AJAX Search with Pagination --}}
<script>
let currentSearchQuery = '';

document.getElementById('searchInput').addEventListener('keyup', function() {
    currentSearchQuery = this.value;
    searchAuditLogs(currentSearchQuery, 1);
});

function searchAuditLogs(query, page = 1) {
    const url = new URL(`{{ route('admin.audit.trail.search') }}`);
    url.searchParams.append('query', query);
    url.searchParams.append('page', page);

    fetch(url.toString())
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
                document.getElementById('paginationWrapper').innerHTML = '';
                return;
            }
            
            res.data.forEach((app, index) => {
                tbody.innerHTML += `
                    <tr>
                        <td>
                            <span class="fw-bold" style="color: var(--primary-green);">
                                ${(res.current_page - 1) * res.per_page + index + 1}
                            </span>
                        </td>
                        <td class="fw-semibold">${app.applicant}</td>
                        <td>
                            <span class="badge-ip">${app.ip_group}</span>
                        </td>
                        <td>${app.purpose}</td>
                        <td>${app.approved_by}</td>
                        <td>
                            <div style="color: var(--primary-green); font-weight: 500;">
                                ${app.approved_at}
                            </div>
                        </td>
                    </tr>
                `;
            });

            // Build pagination links
            let paginationHTML = '<nav aria-label="Page navigation"><ul class="pagination">';
            
            // Previous link
            if (res.current_page > 1) {
                paginationHTML += `
                    <li class="page-item">
                        <a class="page-link" href="#" data-page="${res.current_page - 1}" data-query="${query}">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                `;
            } else {
                paginationHTML += `
                    <li class="page-item disabled">
                        <span class="page-link">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                    </li>
                `;
            }

            // Page links
            for (let i = 1; i <= res.last_page; i++) {
                if (i === res.current_page) {
                    paginationHTML += `
                        <li class="page-item active">
                            <span class="page-link">${i}</span>
                        </li>
                    `;
                } else if (i >= res.current_page - 2 && i <= res.current_page + 2) {
                    paginationHTML += `
                        <li class="page-item">
                            <a class="page-link" href="#" data-page="${i}" data-query="${query}">${i}</a>
                        </li>
                    `;
                }
            }

            // Next link
            if (res.current_page < res.last_page) {
                paginationHTML += `
                    <li class="page-item">
                        <a class="page-link" href="#" data-page="${res.current_page + 1}" data-query="${query}">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                `;
            } else {
                paginationHTML += `
                    <li class="page-item disabled">
                        <span class="page-link">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    </li>
                `;
            }

            paginationHTML += '</ul></nav>';
            document.getElementById('paginationWrapper').innerHTML = paginationHTML;

            // Add event listeners sa pagination links
            document.querySelectorAll('.pagination a').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const page = link.getAttribute('data-page');
                    const q = link.getAttribute('data-query');
                    searchAuditLogs(q, page);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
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
}

// Handle pagination link clicks
document.addEventListener('click', function(e) {
    if (e.target.closest('.pagination a')) {
        e.preventDefault();
    }
});
</script>
@endsection
