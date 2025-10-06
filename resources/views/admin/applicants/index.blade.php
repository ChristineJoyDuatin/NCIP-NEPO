@extends('layouts.admin')

@section('title', 'Applicants')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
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

.shadow-box {
    background: #fff; 
    padding: 15px 20px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

.search-wrapper {
    position: relative;
    width: 350px;
}

.search-wrapper input {
    padding-left: 40px;
    border: 2px solid #e5e5e5;
    transition: all 0.3s ease;
}

.search-wrapper input:focus {
    border-color: var(--primary-green);
    box-shadow: 0 0 0 3px rgba(62, 123, 39, 0.1);
}

.search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    pointer-events: none;
}
.custom-table table th {
    color: #fff !important;
    font-size: 14px !important;
    background: #3E7B27 !important;
}
.tab-navigation {
    display: flex;
    gap: 8px;
    background: #fff;
    padding: 12px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.tab-btn {
    padding: 10px 24px;
    border-radius: 5px;
    border: none;
    background: transparent;
    color: #222;
    font-weight: 600;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-block;
}


.tab-btn:hover {
    background: #f8f9fa;
    color: #3E7B27;
}

.tab-btn.active {
    background: var(--primary-green);
    color: white;
}

.view-switcher {
    display: flex;
    gap: 8px;
    background: #fff;
    padding: 8px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.view-btn {
    padding: 8px 20px;
    border-radius: 6px;
    border: none;
    background: #f8f9fa;
    color: #6c757d;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.2s ease;
    text-decoration: none;
    display: inline-block;
}

.view-btn.active {
    background: var(--primary-green);
    color: white;
}

.stats-badge {
    background: var(--primary-green-light);
    color: var(--primary-green);
    padding: 8px 16px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
}

.custom-table {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}

.custom-table thead {
    background: var(--primary-green);
}

.custom-table thead th {
    color: white;
    font-weight: 600;
    padding: 16px 12px;
    font-size: 14px;
    border: none;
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

.avatar-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-hover) 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 14px;
    flex-shrink: 0;
}

.status-badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

.status-approved {
    background: #d4edda;
    color: #155724;
}

.status-returned {
    background: #f8d7da;
    color: #721c24;
}

.status-admin {
    background: #fff3cd;
    color: #856404;
}

.status-default {
    background: #e9ecef;
    color: #495057;
}

.info-badge {
    background: #e7f3ff;
    color: #0056b3;
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
    display: inline-block;
}

.action-btn {
    border: none;
    background: none;
    color: #6c757d;
    padding: 4px 8px;
    cursor: pointer;
}

.action-btn:hover {
   background: #f8f9fa;
    border-radius: 5px;
}

.dropdown-menu {
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.12);
    border-radius: 10px;
    padding: 8px;
}

.dropdown-item {
    padding: 10px 14px;
    border-radius: 6px;
    font-size: 14px;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background: var(--primary-green-light);
    color: var(--primary-green);
}

.dropdown-item i {
    width: 20px;
}

.purpose-list {
    list-style: none;
    padding: 0;
    margin: 0;
    font-size: 13px;
}

.purpose-list li {
    padding: 2px 0;
}

.purpose-list li:before {
    content: "•";
    color: var(--primary-green);
    font-weight: bold;
    display: inline-block;
    width: 12px;
}

.address-text {
    font-size: 13px;
    line-height: 1.4;
    color: #495057;
}

.loading-spinner {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
}

@media (max-width: 768px) {
    .search-wrapper {
        width: 100%;
    }
    
    .tab-navigation {
        flex-wrap: wrap;
    }
    
    .view-switcher {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="main">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

     <div class="header">
       <h2><i class="fas fa-users me-2" style="color: var(--primary-green);"></i>Applicant Management</h2>
    </div>

    {{-- Top Controls --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3 shadow-box">
        <div class="search-wrapper">
            <i class="fas fa-search search-icon"></i>
            <input
                type="text"
                id="searchInput"
                class="form-control"
                placeholder="Search by name or email..."
                value="{{ request('search') }}"
            />
            <div id="searchSpinner" class="loading-spinner" style="display: none;">
                <div class="spinner-border spinner-border-sm text-success" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>
        
        <div class="view-switcher">
            <a href="{{ route('admin.applicants.index') }}" 
               class="view-btn {{ request()->routeIs('admin.applicants.index') ? 'active' : '' }}">
                <i class="fas fa-file-alt me-1"></i> Application
            </a>
            <a href="{{ route('admin.applicants.accounts') }}" 
               class="view-btn {{ request()->routeIs('admin.applicants.accounts') ? 'active' : '' }}">
                <i class="fas fa-users me-1"></i> Account
            </a>
        </div>
    </div>
    
    {{-- Status Tabs & Count --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="tab-navigation">
            <a class="tab-btn {{ $status === 'all' ? 'active' : '' }}" 
               href="{{ route('admin.applicants.index', ['status' => 'all']) }}">
                All
            </a>
            <a class="tab-btn {{ $status === 'Approved' ? 'active' : '' }}" 
               href="{{ route('admin.applicants.index', ['status' => 'Approved']) }}">
                Approved
            </a>
            <a class="tab-btn {{ $status === 'Admin Approval' ? 'active' : '' }}" 
               href="{{ route('admin.applicants.index', ['status' => 'Admin Approval']) }}">
                Admin Approval
            </a>
            <a class="tab-btn {{ $status === 'Returned' ? 'active' : '' }}" 
               href="{{ route('admin.applicants.index', ['status' => 'Returned']) }}">
                Returned
            </a>
        </div>
        
        <div class="stats-badge">
            <i class="fas fa-users me-2"></i>
            <span id="applicantCount">{{ $applications->total() }}</span> 
            <span>Applicant(s)</span>
        </div>
    </div>

    {{-- Table --}}
    <div class="custom-table">
        {{-- <table class="table mb-0"> --}}
            <table class="table table-striped ip-table">
            <thead>
                <tr>
                    <th class="text-start ps-4">Name</th>
                    <th class="text-center">Date Applied</th>
                    <th class="text-center">IP Group</th>
                    <th class="text-center">Endorsement</th>
                    <th class="text-center">Purpose</th>
                    <th class="text-center">Address</th>
                    <th class="text-center">Status</th>
                    <th class="text-center pe-4">Action</th>
                </tr>
            </thead>
            <tbody id="applicantsTableBody">
                @forelse($applications as $coc)
                    <tr class="applicant-row">
                        <td class="text-start ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($coc->applicant->first_name, 0, 1)) }}{{ strtoupper(substr($coc->applicant->last_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold mb-1">{{ $coc->applicant->first_name }} {{ $coc->applicant->last_name }}</div>
                                    <small class="text-muted">{{ $coc->applicant->email ?? '-' }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="fw-medium" style="color: var(--primary-green);">
                                {{ $coc->created_at?->format('M d, Y') ?? '-' }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="info-badge">{{ $coc->applicant->tribe ?? '-' }}</span>
                        </td>
                        <td class="text-center">
                            @if(!empty($coc->classification))
                                @foreach($coc->classification as $class)
                                    <span class="info-badge me-1">{{ $class }}</span>
                                @endforeach
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        @php
                            $step1 = json_decode($coc->step1, true);
                        @endphp
                        <td class="text-center">
                            @if(!empty($step1['purpose']))
                                <ul class="purpose-list text-start d-inline-block">
                                    @foreach($step1['purpose'] as $p)
                                        <li>{{ $p }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            @if(!empty($step1['purpose_others']))
                                <div class="mt-1"><small><strong>Other:</strong> {{ $step1['purpose_others'] }}</small></div>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="address-text">
                                @if(!empty($step1))
                                    {{ ucwords(strtolower($step1['province_name'] ?? '')) }},<br>
                                    {{ ucwords(strtolower($step1['municipality_name'] ?? '')) }},<br>
                                    {{ ucwords(strtolower($step1['barangay_name'] ?? '')) }}
                                @else
                                    {{ $coc->applicant->address ?? '-' }}
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            @if($coc->coc_status === 'Approved')
                                <span class="status-badge status-approved">Approved</span>
                            @elseif($coc->coc_status === 'Returned')
                                <span class="status-badge status-returned">Returned</span>
                            @elseif($coc->coc_status === 'Admin Approval')
                                <span class="status-badge status-admin">Admin Approval</span>
                            @else
                                <span class="status-badge status-default">{{ $coc->coc_status }}</span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            <div class="dropdown">
                                <button class="action-btn" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="{{ route('admin.applicants.transaction', $coc->applicant->id) }}" class="dropdown-item">
                                            <i class="fas fa-history"></i>Transaction
                                        </a>
                                    </li>
                                    @if($coc->coc_status === 'Admin Approval')
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button type="button" 
                                                    class="dropdown-item text-success"
                                                    onclick="showApproveModal('{{ $coc->applicant->first_name }} {{ $coc->applicant->last_name }}', '{{ $coc->id }}')">
                                                <i class="fas fa-check"></i>Approve (Issue COC)
                                            </button>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">
                            <i class="fas fa-inbox fa-3x mb-3 d-block" style="opacity: 0.3;"></i>
                            <p class="mb-0">No applications found.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="text-muted" id="paginationInfo">
            Showing {{ $applications->firstItem() ?? 0 }} to {{ $applications->lastItem() ?? 0 }} of {{ $applications->total() }} entries
        </div>
        <div id="paginationLinks">
            {{ $applications->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

{{-- Modals (keeping your existing modals unchanged) --}}
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle me-2"></i>Approve Application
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
                    <i class="fas fa-check me-2"></i>Approve & Issue COC
                </button>
            </div>
        </div>
    </div>
</div>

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

<script>
// Your existing JavaScript remains unchanged
let currentApplicantId = null;
let currentApplicationId = null;
let actionType = null;
let searchTimeout = null;

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchSpinner = document.getElementById('searchSpinner');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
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

        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                clearTimeout(searchTimeout);
                searchSpinner.style.display = 'block';
                performSearch(this.value.trim());
            }
        });
    }
});

function performSearch(searchTerm) {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const status = '{{ $status }}';
    
    fetch('{{ route("admin.applicants.search") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({
            search: searchTerm,
            status: status
        })
    })
    .then(response => {
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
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
                <td colspan="8" class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-3x mb-3 d-block" style="opacity: 0.3;"></i>
                    <p class="mb-0">No applications found.</p>
                </td>
            </tr>
        `;
        return;
    }
    
    let html = '';
    applicants.forEach(coc => {
        let statusBadge = '';
        if (coc.coc_status === 'Approved') {
            statusBadge = '<span class="status-badge status-approved">Approved</span>';
        } else if (coc.coc_status === 'Returned') {
            statusBadge = '<span class="status-badge status-returned">Returned</span>';
        } else if (coc.coc_status === 'Admin Approval') {
            statusBadge = '<span class="status-badge status-admin">Admin Approval</span>';
        } else {
            statusBadge = `<span class="status-badge status-default">${coc.coc_status || 'Pending'}</span>`;
        }
        
        let classificationBadges = '-';
        if (coc.classification && coc.classification.length > 0) {
            classificationBadges = coc.classification.map(cls => 
                `<span class="info-badge me-1">${cls}</span>`
            ).join('');
        } else if (coc.endorsement) {
            classificationBadges = `<span class="info-badge me-1">${coc.endorsement}</span>`;
        }
        
        const appDate = coc.created_at ? new Date(coc.created_at) : null;
        const dateFormatted = appDate ? appDate.toLocaleDateString('en-US', { 
            month: 'short', 
            day: 'numeric', 
            year: 'numeric' 
        }) : '-';
        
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
                    <div class="d-flex align-items-center gap-3">
                        <div class="avatar-circle">${initials}</div>
                        <div>
                            <div class="fw-semibold mb-1">${firstName} ${lastName}</div>
                            <small class="text-muted">${email}</small>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    <div class="fw-medium" style="color: var(--primary-green);">${dateFormatted}</div>
                </td>
                <td class="text-center">
                    <span class="info-badge">${tribe}</span>
                </td>
                <td class="text-center">${classificationBadges}</td>
                <td class="text-center">${purpose}</td>
                <td class="text-center">
                    <div class="address-text">${address}</div>
                </td>
                <td class="text-center">${statusBadge}</td>
                <td class="text-center pe-4">
                    <div class="dropdown">
                        <button class="action-btn" data-bs-toggle="dropdown">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a href="/admin/applicants/${coc.applicant_id || coc.id}/transaction" class="dropdown-item">
                                    <i class="fas fa-history"></i>Transaction
                                </a>
                            </li>
                            ${coc.coc_status === 'Admin Approval' ? `
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button type="button" 
                                            class="dropdown-item text-success"
                                            onclick="showApproveModal('${firstName} ${lastName}', '${coc.id}')">
                                        <i class="fas fa-check"></i>Approve (Issue COC)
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
    if (countElement) countElement.textContent = total || 0;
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
    
    if (paginationLinks) {
        paginationLinks.innerHTML = pagination.links || '';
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
        if (alertDiv.parentNode) alertDiv.remove();
    }, 5000);
}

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
        } else if (type === 'declined') {
            header.className = 'modal-header bg-warning text-white';
            title.textContent = 'Application Declined';
            icon.innerHTML = '<i class="fas fa-exclamation-triangle text-warning" style="font-size: 3rem;"></i>';
            btn.className = 'btn btn-warning';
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

document.addEventListener('DOMContentLoaded', function() {
    currentApplicantId = null;
    currentApplicationId = null;
    actionType = null;
});
</script>

@endsection
