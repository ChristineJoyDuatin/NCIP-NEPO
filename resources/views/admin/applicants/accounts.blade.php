@extends('layouts.admin')

@section('title', 'Approved Accounts')

@section('content')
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

.custom-table table th {
    color: #fff !important;
    font-size: 14px !important;
    background: #3E7B27 !important;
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
    background: #d4edda;
    color: #155724;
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
    <div class="custom-table">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Name</th>
                    <th>Email</th>
                    <th class="text-center">Contact</th>
                    <th class="text-center">Tribe</th>
                    <th class="text-center">Status</th>
                    <th class="text-center pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($approvedUsers as $user)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($user->first_name, 0, 1)) }}{{ strtoupper(substr($user->last_name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $user->first_name }} {{ $user->last_name }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="text-muted">{{ $user->email }}</span>
                        </td>
                        <td class="text-center">
                            <span class="text-muted">{{ $user->contact ?? '—' }}</span>
                        </td>
                        <td class="text-center">
                            <span class="fw-medium" style="color: var(--primary-green);">{{ $user->tribe ?? '—' }}</span>
                        </td>
                        <td class="text-center">
                            <span class="status-badge">Active</span>
                        </td>
                        <td class="text-center pe-4">
                            <div class="dropdown">
                                <button class="action-btn" data-bs-toggle="dropdown">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a href="{{ route('admin.applicants.transaction', $user->id) }}" class="dropdown-item">
                                            <i class="fas fa-history"></i>Transaction
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('admin.applicants.accounts.archive', $user->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fas fa-archive"></i>Archive
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="fas fa-inbox fa-3x mb-3 d-block" style="opacity: 0.3;"></i>
                            <p class="mb-0">No approved accounts found.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $approvedUsers->links('pagination::bootstrap-4') }}
    </div>
</div>

@endsection
