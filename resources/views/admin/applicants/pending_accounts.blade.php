@extends('layouts.admin')

@section('title', 'Pending Accounts')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root {
    --primary-green: #3E7B27;
    --primary-green-hover: #2f5f1e;
    --primary-green-light: #f0f7ed;
}

.search-wrapper {
    position: relative;
    width: 320px;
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

.table-responsive-scroll table th {
    color: #fff !important;
    font-size: 14px !important;
    background: #3E7B27 !important;
}
/* Make the table scrollable horizontally and vertically */
.table-responsive-scroll {
    max-height: 500px; 
    overflow-y: auto;
    overflow-x: auto;
    border-radius: 12px;
    scrollbar-width: thin;
    scrollbar-color: #222 #f0f7ed;
}

/* Optional: smooth scrolling and styled scrollbar (for Webkit browsers) */
.table-responsive-scroll::-webkit-scrollbar {
    height: 8px;
    width: 8px;
}
.table-responsive-scroll::-webkit-scrollbar-thumb {
    background: #3E7B27;
    border-radius: 10px;
}
.table-responsive-scroll::-webkit-scrollbar-track {
    background: #f0f7ed;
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

.view-btn:hover {
    background: var(--primary-green-light);
    color: var(--primary-green);
}

.view-btn.active:hover {
    background: var(--primary-green-hover);
    color: white;
}

. .table-responsive-scroll{
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}

..table-responsive-scroll thead {
    background: var(--primary-green);
}

.table-responsive-scroll thead th {
    color: white;
    font-weight: 600;
    padding: 16px 12px;
    font-size: 14px;
    border: none;
}

..table-responsive-scroll tbody tr {
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.2s ease;
}

.table-responsive-scroll tbody tr:hover {
    background: #f8fdf5;
}

..table-responsive-scroll tbody td {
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
    background: #fff3cd;
    color: #856404;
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

.dropdown-item.text-success:hover {
    background: #d4edda;
    color: #155724;
}

.dropdown-item.text-danger:hover {
    background: #fee;
    color: #dc3545;
}

.dropdown-item i {
    width: 20px;
}

@media (max-width: 768px) {
    .search-wrapper {
        width: 100%;
    }
    
    .view-switcher {
        width: 100%;
        justify-content: center;
        flex-wrap: wrap;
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
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Top Controls --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="search-wrapper">
            <form action="{{ route('admin.applicants.accounts') }}" method="GET">
                <i class="fas fa-search search-icon"></i>
                <input type="text" 
                       name="search" 
                       class="form-control"
                       placeholder="Search by name or email..." 
                       value="{{ request('search') }}">
            </form>
        </div>
        
        <div class="view-switcher">
            <a href="{{ route('admin.applicants.index') }}" 
               class="view-btn {{ request()->routeIs('admin.applicants.index') ? 'active' : '' }}">
                <i class="fas fa-file-alt me-1"></i> Application
            </a>
            <a href="{{ route('admin.applicants.accounts') }}" 
               class="view-btn {{ request()->routeIs('admin.applicants.accounts') ? 'active' : '' }}">
                <i class="fas fa-check-circle me-1"></i> Approved
            </a>
            <a href="{{ route('admin.applicants.pending') }}" 
               class="view-btn {{ request()->routeIs('admin.applicants.pending') ? 'active' : '' }}">
                <i class="fas fa-clock me-1"></i> Pending
            </a>
        </div>
    </div>

    {{-- Table --}}
    <div class="custom-table table-responsive-scroll">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Name</th>
                    <th>Email</th>
                    <th class="text-center">Contact</th>
                    <th class="text-center">Status</th>
                    <th class="text-center pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingAccounts as $account)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($account->first_name, 0, 1)) }}{{ strtoupper(substr($account->last_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $account->first_name }} {{ $account->last_name }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-muted">{{ $account->email }}</span>
                        </td>
                        <td class="text-center">
                            <span class="text-muted">{{ $account->contact ?? 'N/A' }}</span>
                        </td>
                        <td class="text-center">
                            <span class="status-badge">{{ ucfirst($account->status) }}</span>
                        </td>
                        <td class="text-center pe-4">
                            <div class="dropdown">
                                <button class="action-btn" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.applicants.view', $account->id) }}">
                                            <i class="fas fa-eye"></i>View Details
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <button type="button" 
                                                class="dropdown-item text-success"
                                                onclick="showApproveModal('{{ $account->first_name }} {{ $account->last_name }}', '{{ $account->id }}')">
                                            <i class="fas fa-check-circle"></i>Approve Account
                                        </button>
                                    </li>
                                    <li>
                                        <button type="button" 
                                                class="dropdown-item text-danger"
                                                onclick="showDeclineModal('{{ $account->first_name }} {{ $account->last_name }}', '{{ $account->id }}', '{{ $account->email }}')">
                                            <i class="fas fa-times-circle"></i>Decline & Remove
                                        </button>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="fas fa-inbox fa-3x mb-3 d-block" style="opacity: 0.3;"></i>
                            <p class="mb-0">No pending accounts found.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Approve Modal --}}
<div class="modal fade" id="approveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-user-check me-2"></i>Approve Account
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-3">
                    <i class="fas fa-shield-alt text-success" style="font-size: 3rem;"></i>
                </div>
                <h6 class="fw-bold mb-3">Confirm Account Approval</h6>
                <p class="mb-0">Are you sure you want to approve the account for <strong id="approveAccountName"></strong>?</p>
                <small class="text-muted">This will move the account to active IP accounts and send a welcome email.</small>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success" onclick="submitApproval()">
                    <i class="fas fa-check me-2"></i>Approve Account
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
                    <i class="fas fa-user-times me-2"></i>Decline & Remove Account
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                    <h6 class="fw-bold mt-3 mb-2">Decline Account Registration</h6>
                    <p class="mb-0">You are about to decline <strong id="declineAccountName"></strong>'s account registration.</p>
                    <small class="text-muted">This account will be permanently removed from the database.</small>
                </div>
                
                <div class="text-start">
                    <label class="form-label fw-bold text-danger">
                        <i class="fas fa-clipboard-list me-1"></i>Reason for Decline (Required):
                    </label>
                    <textarea id="declineReason" class="form-control" rows="4" 
                              placeholder="Please specify what needs to be corrected or why this account is being declined..."></textarea>
                    <div class="form-text">
                        <strong>This message will be sent via email to:</strong> <span id="declineAccountEmail" class="text-primary"></span>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" onclick="submitDecline()" id="declineSubmitBtn">
                    <i class="fas fa-trash me-2"></i>Decline & Remove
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
                <button type="button" class="btn" id="resultModalBtn" onclick="reloadPage()">OK</button>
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

<script>
let currentAccountId = null;
let actionType = null;

function showApproveModal(accountName, accountId) {
    document.getElementById('approveAccountName').textContent = accountName;
    currentAccountId = accountId;
    actionType = 'approve';
    
    const modal = new bootstrap.Modal(document.getElementById('approveModal'));
    modal.show();
}

function showDeclineModal(accountName, accountId, accountEmail) {
    document.getElementById('declineAccountName').textContent = accountName;
    document.getElementById('declineAccountEmail').textContent = accountEmail;
    currentAccountId = accountId;
    actionType = 'decline';
    
    document.getElementById('declineReason').value = '';
    
    const modal = new bootstrap.Modal(document.getElementById('declineModal'));
    modal.show();
}

function submitApproval() {
    if (!currentAccountId) return;
    
    hideCurrentModal();
    showLoadingModal();
    
    const token = getCSRFToken();
    if (!token) {
        hideLoadingModal();
        showResultModal(false, 'CSRF token not found. Please refresh the page.', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('_token', token);
    
    console.log('Approving account ID:', currentAccountId);
    
    fetch(`/admin/applicants/${currentAccountId}/approve`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        hideLoadingModal();
        showResultModal(data.success, data.message, 'approved');
    })
    .catch(error => {
        console.error('Error:', error);
        hideLoadingModal();
        showResultModal(false, 'Error approving account: ' + error.message, 'error');
    });
}

function submitDecline() {
    if (!currentAccountId) return;
    
    const reason = document.getElementById('declineReason').value.trim();
    if (!reason) {
        alert('Please provide a reason for declining this account.');
        return;
    }
    
    hideCurrentModal();
    showLoadingModal();
    
    const token = getCSRFToken();
    if (!token) {
        hideLoadingModal();
        showResultModal(false, 'CSRF token not found. Please refresh the page.', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('_token', token);
    formData.append('reason', reason);
    
    console.log('Declining account ID:', currentAccountId);
    console.log('Decline reason:', reason);
    
    fetch(`/admin/applicants/${currentAccountId}/decline`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        hideLoadingModal();
        showResultModal(data.success, data.message, 'declined');
    })
    .catch(error => {
        console.error('Error:', error);
        hideLoadingModal();
        showResultModal(false, 'Error declining account: ' + error.message, 'error');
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
            title.textContent = 'Account Approved';
            icon.innerHTML = '<i class="fas fa-user-check text-success" style="font-size: 3rem;"></i>';
            btn.className = 'btn btn-success';
        } else if (type === 'declined') {
            header.className = 'modal-header bg-warning text-white';
            title.textContent = 'Account Declined';
            icon.innerHTML = '<i class="fas fa-user-times text-warning" style="font-size: 3rem;"></i>';
            btn.className = 'btn btn-warning';
        }
    } else {
        header.className = 'modal-header bg-danger text-white';
        title.textContent = 'Error';
        icon.innerHTML = '<i class="fas fa-exclamation-circle text-danger" style="font-size: 3rem;"></i>';
        btn.className = 'btn btn-danger';
    }
    
    messageEl.textContent = message;
    
    const resultModal = new bootstrap.Modal(modal);
    resultModal.show();
}

function getCSRFToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
           document.querySelector('input[name="_token"]')?.value;
}

function hideCurrentModal() {
    const modals = ['approveModal', 'declineModal'];
    modals.forEach(modalId => {
        const modalEl = document.getElementById(modalId);
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (modalInstance) {
            modalInstance.hide();
        }
    });
}

function showLoadingModal() {
    const loadingModal = new bootstrap.Modal(document.getElementById('loadingModal'));
    loadingModal.show();
}

function hideLoadingModal() {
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
}

function reloadPage() {
    window.location.reload();
}

document.addEventListener('DOMContentLoaded', function() {
    currentAccountId = null;
    actionType = null;
});
</script>

@endsection
