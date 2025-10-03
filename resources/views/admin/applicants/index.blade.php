@extends('layouts.admin')

@section('title', 'Applicants')

@section('content')
{{-- Add CSRF meta tag to head if not already in layout --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

<div class="main">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    <!-- Clean Filters Section - GREEN THEME -->
    <div class="card mb-4 border-0 shadow-sm bg-transparent">
        <div class="card-body p-3 bg-white rounded shadow-sm">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <!-- Left Side - Title and Search -->
                <div class="d-flex flex-wrap align-items-center gap-3">
                    <h6 class="mb-0 text-success fw-bold">
                        <i class="fas fa-filter me-2"></i>Filter Records
                    </h6>
                    
                    <!-- Search Input -->
                    <div class="position-relative" style="min-width: 280px;">
                        <input type="text" name="search" id="searchInput" 
                               placeholder="Name, address, or IP group" 
                               value="{{ request('search') }}" 
                               class="form-control form-control-sm border-0 bg-light" autocomplete="off">
                        <button type="button" id="clearSearch" class="btn btn-link btn-sm text-secondary position-absolute end-0 top-50 translate-middle-y pe-2" style="display: none; text-decoration: none;">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <!-- Right Side - Filters and Actions -->
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <!-- Filter Dropdowns -->
                    <form method="GET" action="{{ route('admin.applicants.index') }}" id="filterForm" class="d-flex flex-wrap align-items-center gap-2">
                        <!-- Month Filter -->
                        <select name="month" class="form-select form-select-sm border-0 bg-light" style="width: 140px;">
                            <option value="">All Months</option>
                            @foreach(range(1, 12) as $month)
                                <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $month)->format('F') }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Year Filter -->
                        <select name="year" class="form-select form-select-sm border-0 bg-light" style="width: 120px;">
                            <option value="">All Years</option>
                            @php
                                $currentYear = date('Y');
                                $years = range($currentYear, $currentYear - 5);
                            @endphp
                            @foreach($years as $year)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-filter me-1"></i> Apply
                            </button>
                            <button type="button" id="resetFilters" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-redo me-1"></i> Reset
                            </button>
                        </div>
                    </form>

                    <!-- Export Button Only (Removed Add New) -->
                    <div class="d-flex gap-2">
                        <button type="button" id="exportCsv" class="btn btn-success btn-sm">
                            <i class="fas fa-download me-1"></i> Export CSV
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs and Application/Account Buttons -->
    <div class="card border-0 shadow p-3 mb-4" style="min-width: 600px;">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="position-relative" style="width: 280px;">
                <input
                    type="text"
                    id="searchInput"
                    class="form-control form-control-sm rounded-3 ps-5"
                    placeholder="Search by name or email..."
                    value="{{ request('search') }}"
                    style="height: 36px; background: url('data:image/svg+xml;utf8,<svg fill=\'%233E7B27\' xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' width=\'16\' height=\'16\'><path d=\'M10 2a8 8 0 015.29 13.71l4.36 4.36-1.42 1.42-4.36-4.36A8 8 0 1110 2zm0 2a6 6 0 100 12 6 6 0 000-12z\'/></svg>') no-repeat 12px center; background-size: 16px 16px;"
                />
                <div id="searchSpinner" class="position-absolute top-50 end-0 translate-middle-y me-2" style="display: none;">
                    <div class="spinner-border spinner-border-sm text-success" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.applicants.index') }}" 
               class="btn shadow-sm d-flex align-items-center justify-content-center px-4 py-3 text-decoration-none {{ request()->routeIs('admin.applicants.index') ? 'bg-success text-white' : 'bg-light text-dark' }}"
               style="width: 140px; border-radius: 12px; font-weight: 600;">
                Application
            </a>
            <a href="{{ route('admin.applicants.accounts') }}" 
               class="btn shadow-sm d-flex align-items-center justify-content-center px-4 py-3 text-decoration-none {{ request()->routeIs('admin.applicants.accounts') ? 'bg-success text-white' : 'bg-light text-dark' }}"
               style="width: 140px; border-radius: 12px; font-weight: 600;">
                Account
            </a>
        </div>
    </div>
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <ul class="nav nav-tabs mb-0">
            <li class="nav-item">
                <a class="nav-link {{ $status === 'all' ? 'active' : '' }}" 
                   href="{{ route('admin.applicants.index', ['status' => 'all', 'month' => request('month'), 'year' => request('year')]) }}">
                    All
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status === 'Approved' ? 'active' : '' }}" 
                   href="{{ route('admin.applicants.index', ['status' => 'Approved', 'month' => request('month'), 'year' => request('year')]) }}">
                    Approved
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status === 'Admin Approval' ? 'active' : '' }}" 
                   href="{{ route('admin.applicants.index', ['status' => 'Admin Approval', 'month' => request('month'), 'year' => request('year')]) }}">
                    Admin Approval
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $status === 'Returned' ? 'active' : '' }}" 
                   href="{{ route('admin.applicants.index', ['status' => 'Returned', 'month' => request('month'), 'year' => request('year')]) }}">
                    Returned
                </a>
            </li>
        </ul>
        
        <div class="d-flex align-items-center">
            <span class="text-muted me-2">Showing:</span>
            <span id="applicantCount" class="badge bg-success fs-6">{{ $applications->total() }}</span>
            <span class="text-muted ms-1">applicant(s)</span>
        </div>
    </div>

    <div class="table-responsive rounded-3 border shadow-sm">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-success text-white">
                <tr>
                    <th class="text-start ps-4">Name</th>
                    <th class="text-center">Date of Application</th>
                    <th class="text-center">IP Group</th>
                    <th class="text-center">Endorsement</th>
                    <th class="text-center">Purpose</th>
                    <th class="text-center">Address</th>
                    <th class="text-center">COC Status</th>
                    <th class="text-center pe-4">Action</th>
                </tr>
            </thead>
            <tbody id="applicantsTableBody">
                @forelse($applications as $coc)
                    <tr class="applicant-row">
                        <td class="text-start ps-4">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; font-weight: 600;">
                                    {{ strtoupper(substr($coc->applicant->first_name, 0, 1)) }}{{ strtoupper(substr($coc->applicant->last_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $coc->applicant->first_name }} {{ $coc->applicant->last_name }}</div>
                                    <small class="text-muted">{{ $coc->applicant->email ?? '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="text-success fw-medium">{{ $coc->created_at?->format('M d, Y') ?? '-' }}</div>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border">{{ $coc->applicant->tribe ?? '-' }}</span>
                        </td>
                        <td class="text-center">
                            @if(!empty($coc->classification))
                                @foreach($coc->classification as $class)
                                    <span class="badge bg-info me-1">{{ $class }}</span>
                                @endforeach
                            @else
                                -
                            @endif
                        </td>
                        @php
                            $step1 = json_decode($coc->step1, true);
                        @endphp
                        
                        <td class="text-center">
                            @if(!empty($step1['purpose']))
                                <ul class="mb-0 text-start">
                                    @foreach($step1['purpose'] as $p)
                                        <li>{{ $p }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        
                            @if(!empty($step1['purpose_others']))
                                <p class="mb-0"><strong>Other:</strong> {{ $step1['purpose_others'] }}</p>
                            @endif
                        </td>

                        @php
                            $step1 = json_decode($coc->step1, true);
                        @endphp
                        
                        <td class="text-center">
                            @if(!empty($step1))
                                {{ ucwords(strtolower($step1['province_name'] ?? '')) }},
                                {{ ucwords(strtolower($step1['municipality_name'] ?? '')) }},
                                {{ ucwords(strtolower($step1['barangay_name'] ?? '')) }}
                            @else
                                {{ $coc->applicant->address ?? '-' }}
                            @endif
                        </td>

                        <td class="text-center">
                            @if($coc->coc_status === 'Approved')
                                <span class="badge bg-success rounded-pill px-3 py-2">Approved</span>
                            @elseif($coc->coc_status === 'Returned')
                                <span class="badge bg-danger rounded-pill px-3 py-2">Returned</span>
                            @elseif($coc->coc_status === 'Admin Approval')
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Admin Approval</span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3 py-2">{{ $coc->coc_status }}</span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light border rounded-circle" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm rounded-3">
                                    <li>
                                        <a href="{{ route('admin.applicants.transaction', $coc->applicant->id) }}" class="dropdown-item">
                                            <i class="fas fa-history me-2"></i>Transaction
                                        </a>
                                    </li>
                                    @if($coc->coc_status === 'Admin Approval')
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button type="button" 
                                                    class="dropdown-item text-success"
                                                    onclick="showApproveModal('{{ $coc->applicant->first_name }} {{ $coc->applicant->last_name }}', '{{ $coc->id }}')">
                                                <i class="fas fa-check me-2"></i>Approve (Issue COC)
                                            </button>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                            No applications found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-3 d-flex justify-content-between align-items-center">
        <div class="text-muted" id="paginationInfo">
            Showing {{ $applications->firstItem() ?? 0 }} to {{ $applications->lastItem() ?? 0 }} of {{ $applications->total() }} entries
        </div>
        <div id="paginationLinks">
            {{ $applications->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

{{-- Approve Modal --}}
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i>
                    Approve Application
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="fas fa-user-check text-success" style="font-size: 3rem;"></i>
                </div>
                <h6 class="fw-bold mb-3">Confirm Approval</h6>
                <p class="mb-0">Are you sure you want to approve and issue COC to <strong id="approveApplicantName"></strong>?</p>
                <small class="text-muted">This action will generate a Certificate of Confirmation for the applicant.</small>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="submitApproval()">
                    <i class="fas fa-check me-2"></i>
                    Approve & Issue COC
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Decline Modal --}}
<div class="modal fade" id="declineModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-times-circle me-2"></i>
                    Decline Application
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="fas fa-user-times text-danger" style="font-size: 3rem;"></i>
                </div>
                <h6 class="fw-bold mb-3">Confirm Decline</h6>
                <p class="mb-3">Are you sure you want to decline <strong id="declineApplicantName"></strong>'s application?</p>
                <div class="text-start">
                    <label class="form-label fw-bold">Reason for declining (Optional):</label>
                    <textarea id="declineReason" class="form-control" rows="3" placeholder="Enter reason for declining this application..."></textarea>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="submitDecline()">
                    <i class="fas fa-times me-2"></i>
                    Decline Application
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Result Modal --}}
<div class="modal fade" id="resultModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" id="resultModalHeader">
                <h5 class="modal-title" id="resultModalTitle"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div id="resultModalIcon" class="mb-3"></div>
                <p id="resultModalMessage" class="mb-0"></p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn" id="resultModalBtn" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

{{-- Loading Modal --}}
<div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="spinner-border text-success mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mb-0">Processing request...</p>
            </div>
        </div>
    </div>
</div>

<style>
/* Green Theme Variables */
:root {
    --green-primary: #3E7B27;
    --green-hover: #2f5f1e;
}

/* Button Overrides */
.btn-success {
    background-color: var(--green-primary);
    border-color: var(--green-primary);
}

.btn-success:hover,
.btn-success:focus,
.btn-success:active {
    background-color: var(--green-hover);
    border-color: var(--green-hover);
}

.btn-outline-success {
    color: var(--green-primary);
    border-color: var(--green-primary);
}

.btn-outline-success:hover,
.btn-outline-success:focus,
.btn-outline-success:active {
    background-color: var(--green-primary);
    border-color: var(--green-primary);
    color: white;
}

/* Form Focus States */
.form-control:focus,
.form-select:focus {
    border-color: var(--green-primary);
    box-shadow: 0 0 0 0.2rem rgba(62, 123, 39, 0.25);
}

/* Text Colors */
.text-success,
.border-success {
    color: var(--green-primary) !important;
    border-color: var(--green-primary) !important;
}

/* Nav Tabs */
.nav-tabs .nav-link.active {
    color: var(--green-primary);
    border-bottom: 2px solid var(--green-primary);
    font-weight: 600;
}

.nav-tabs .nav-link {
    color: #6c757d;
}

.nav-tabs .nav-link:hover {
    color: var(--green-primary);
}

/* Badge */
.badge.bg-success {
    background-color: var(--green-primary) !important;
}

/* Loading State */
.spinner-border.text-success {
    color: var(--green-primary) !important;
}

/* Clean Filter Styles */
.card-body.bg-light {
    background-color: #f8f9fa !important;
}

.form-select-sm {
    font-size: 0.875rem;
}

.bg-light.border-0 {
    background-color: #f8f9fa !important;
    border: none !important;
}
</style>

<script>
let currentApplicantId = null;
let currentApplicationId = null;
let actionType = null;
let searchTimeout = null;

// AJAX Search Functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const clearButton = document.getElementById('clearSearch');
    const filterForm = document.getElementById('filterForm');
    const resetButton = document.getElementById('resetFilters');
    const searchSpinner = document.getElementById('searchSpinner');
    
    function toggleClearButton() {
        if (searchInput.value.trim().length > 0) {
            clearButton.style.display = 'block';
        } else {
            clearButton.style.display = 'none';
        }
    }

    toggleClearButton();

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            toggleClearButton();
            clearTimeout(searchTimeout);
            const searchTerm = this.value.trim();
            
            if (searchTerm.length >= 2 || searchTerm.length === 0) {
                searchSpinner.style.display = 'block';
                searchTimeout = setTimeout(() => {
                    performSearch(searchTerm);
                }, 500);
            } else {
                searchSpinner.style.display = 'none';
            }
        });

        // Handle Enter key to submit search
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                clearTimeout(searchTimeout);
                searchSpinner.style.display = 'block';
                performSearch(this.value.trim());
            }
        });
    }

    clearButton.addEventListener('click', function() {
        searchInput.value = '';
        toggleClearButton();
        searchSpinner.style.display = 'block';
        performSearch('');
    });

    resetButton.addEventListener('click', function() {
        filterForm.reset();
        toggleClearButton();
        searchSpinner.style.display = 'block';
        performSearch('');
    });

    // Add event listeners for month and year filters
    document.querySelectorAll('select[name="month"], select[name="year"]').forEach(select => {
        select.addEventListener('change', function() {
            searchSpinner.style.display = 'block';
            performSearch(document.getElementById('searchInput').value.trim());
        });
    });

    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        searchSpinner.style.display = 'block';
        performSearch(document.getElementById('searchInput').value.trim());
    });
});

function performSearch(searchTerm) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const status = '{{ $status }}';
    const month = document.querySelector('select[name="month"]')?.value || '';
    const year = document.querySelector('select[name="year"]')?.value || '';
    
    fetch('{{ route("admin.applicants.search") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            search: searchTerm,
            status: status,
            month: month,
            year: year
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        document.getElementById('searchSpinner').style.display = 'none';
        
        if (data.success) {
            updateTable(data.applicants, data.pagination);
            updateCount(data.total);
            updatePaginationInfo(data.pagination);
        } else {
            console.error('Search failed:', data.message);
            showError('Search failed: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error during search:', error);
        document.getElementById('searchSpinner').style.display = 'none';
        showError('Search error: ' + error.message);
    });
}

function updateTable(applicants, pagination) {
    const tbody = document.getElementById('applicantsTableBody');
    
    if (!applicants || applicants.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center text-muted py-4">
                    <i class="fas fa-inbox fa-2x mb-3 d-block"></i>
                    No applications found.
                </td>
            </tr>
        `;
        return;
    }
    
    let html = '';
    applicants.forEach(coc => {
        // Handle status badges
        let statusBadge = '';
        if (coc.coc_status === 'Approved') {
            statusBadge = '<span class="badge bg-success rounded-pill px-3 py-2">Approved</span>';
        } else if (coc.coc_status === 'Returned') {
            statusBadge = '<span class="badge bg-danger rounded-pill px-3 py-2">Returned</span>';
        } else if (coc.coc_status === 'Admin Approval') {
            statusBadge = '<span class="badge bg-warning text-dark rounded-pill px-3 py-2">Admin Approval</span>';
        } else {
            statusBadge = `<span class="badge bg-secondary rounded-pill px-3 py-2">${coc.coc_status || 'Pending'}</span>`;
        }
        
        // Handle classification badges
        let classificationBadges = '-';
        if (coc.classification && coc.classification.length > 0) {
            classificationBadges = coc.classification.map(cls => 
                `<span class="badge bg-info me-1">${cls}</span>`
            ).join('');
        } else if (coc.endorsement) {
            classificationBadges = `<span class="badge bg-info me-1">${coc.endorsement}</span>`;
        }
        
        // Format dates safely
        const appDate = coc.created_at ? new Date(coc.created_at) : null;
        const dateFormatted = appDate ? appDate.toLocaleDateString('en-US', { 
            month: 'short', 
            day: 'numeric', 
            year: 'numeric' 
        }) : '-';
        
        // Get name initials safely
        const firstName = coc.first_name || coc.applicant?.first_name || '';
        const lastName = coc.last_name || coc.applicant?.last_name || '';
        const email = coc.email || coc.applicant?.email || '-';
        const tribe = coc.tribe || coc.applicant?.tribe || '-';
        const initials = (firstName.charAt(0) + lastName.charAt(0)).toUpperCase() || '--';
        const purpose = coc.purpose || '-';
        const address = coc.address || coc.applicant?.address || '-';
        
        html += `
            <tr class="applicant-row">
                <td class="text-start ps-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3" 
                             style="width: 40px; height: 40px; font-weight: 600;">
                            ${initials}
                        </div>
                        <div>
                            <div class="fw-semibold">${firstName} ${lastName}</div>
                            <small class="text-muted">${email}</small>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="text-success fw-medium">${dateFormatted}</div>
                </td>
                <td class="text-center">
                    <span class="badge bg-light text-dark border">${tribe}</span>
                </td>
                <td class="text-center">
                    ${classificationBadges}
                </td>
                <td class="text-center">${purpose}</td>
                <td class="text-center">${address}</td>
                <td class="text-center">
                    ${statusBadge}
                </td>
                <td class="text-center pe-4">
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light border rounded-circle" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm rounded-3">
                            <li>
                                <a href="/admin/applicants/${coc.applicant_id || coc.id}/transaction" class="dropdown-item">
                                    <i class="fas fa-history me-2"></i>Transaction
                                </a>
                            </li>
                            ${coc.coc_status === 'Admin Approval' ? `
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button type="button" 
                                            class="dropdown-item text-success"
                                            onclick="showApproveModal('${firstName} ${lastName}', '${coc.id}')">
                                        <i class="fas fa-check me-2"></i>Approve (Issue COC)
                                    </button>
                                </li>
                            ` : ''}
                        </ul>
                    </div>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

function updateCount(total) {
    const countElement = document.getElementById('applicantCount');
    if (countElement) {
        countElement.textContent = total || 0;
    }
}

function updatePaginationInfo(pagination) {
    const paginationInfo = document.getElementById('paginationInfo');
    const paginationLinks = document.getElementById('paginationLinks');
    
    if (paginationInfo && pagination) {
        const from = pagination.from || 0;
        const to = pagination.to || 0;
        const total = pagination.total || 0;
        
        paginationInfo.textContent = `Showing ${from} to ${to} of ${total} entries`;
    }
    
    if (paginationLinks && pagination.links) {
        paginationLinks.innerHTML = pagination.links;
    } else if (paginationLinks) {
        paginationLinks.innerHTML = '';
    }
}

function showError(message) {
    console.error('Search Error:', message);
    
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed top-0 end-0 m-3';
    alertDiv.style.zIndex = '9999';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Rest of your existing functions remain the same...
function showApproveModal(applicantName, applicationId) {
    document.getElementById('approveApplicantName').textContent = applicantName;
    currentApplicationId = applicationId;
    actionType = 'approve';
    
    const modal = new bootstrap.Modal(document.getElementById('approveModal'));
    modal.show();
}

function submitApproval() {
    if (!currentApplicationId) return;
    
    const approveModal = bootstrap.Modal.getInstance(document.getElementById('approveModal'));
    approveModal.hide();
    
    const loadingModal = new bootstrap.Modal(document.getElementById('loadingModal'));
    loadingModal.show();
    
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                  document.querySelector('input[name="_token"]')?.value;
    
    if (!token) {
        console.error('CSRF token not found');
        loadingModal.hide();
        showResultModal(false, 'CSRF token not found. Please refresh the page.', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('_token', token);
    
    fetch(`/admin/applicants/${currentApplicationId}/coc-approve`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        const loadingModalEl = document.getElementById('loadingModal');
        const loadingModalInstance = bootstrap.Modal.getInstance(loadingModalEl);
        if (loadingModalInstance) {
            loadingModalInstance.dispose();
        }
        loadingModalEl.style.display = 'none';
        loadingModalEl.removeAttribute('aria-hidden');
        document.body.classList.remove('modal-open');
        
        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.remove();
        }
        
        showResultModal(data.success, data.message, 'approved');
    })
    .catch(error => {
        console.error('Error:', error);
        const loadingModalEl = document.getElementById('loadingModal');
        const loadingModalInstance = bootstrap.Modal.getInstance(loadingModalEl);
        if (loadingModalInstance) {
            loadingModalInstance.dispose();
        }
        loadingModalEl.style.display = 'none';
        loadingModalEl.removeAttribute('aria-hidden');
        document.body.classList.remove('modal-open');
        
        const backdrop = document.querySelector('.modal-backdrop');
        if (backdrop) {
            backdrop.remove();
        }
        
        showResultModal(false, 'An error occurred while processing the approval: ' + error.message, 'error');
    });
}

function showResultModal(success, message, type) {
    const modal = document.getElementById('resultModal');
    const header = document.getElementById('resultModalHeader');
    const title = document.getElementById('resultModalTitle');
    const icon = document.getElementById('resultModalIcon');
    const messageEl = document.getElementById('resultModalMessage');
    const btn = document.getElementById('resultModalBtn');
    
    if (success) {
        if (type === 'approved') {
            header.className = 'modal-header bg-success text-white';
            title.textContent = 'Application Approved';
            icon.innerHTML = '<i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>';
            btn.className = 'btn btn-success';
        }
    } else {
        header.className = 'modal-header bg-danger text-white';
        title.textContent = 'Error';
        icon.innerHTML = '<i class="fas fa-times-circle text-danger" style="font-size: 3rem;"></i>';
        btn.className = 'btn btn-danger';
    }
    
    messageEl.textContent = message;
    
    const resultModal = new bootstrap.Modal(modal);
    resultModal.show();
    
    modal.addEventListener('hidden.bs.modal', function () {
        window.location.reload();
    });
}

// Clean up on page load
document.addEventListener('DOMContentLoaded', function() {
    currentApplicantId = null;
    currentApplicationId = null;
    actionType = null;
});
</script>

{{-- Add Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

@endsection
