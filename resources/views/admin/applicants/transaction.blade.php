@extends('layouts.admin')
@section('title', 'COC Application History')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                <div>
                    <h4 class="mb-1 fw-bold text-dark">
                        <i class="fas fa-user-circle text-primary me-2"></i>
                        {{ $applicant->first_name }} {{ $applicant->last_name }}
                    </h4>
                    <p class="text-muted mb-0">
                        <i class="fas fa-envelope me-2"></i>{{ $applicant->email }}
                        @if($applicant->contact)
                            <span class="ms-3"><i class="fas fa-phone me-2"></i>{{ $applicant->contact }}</span>
                        @endif
                    </p>
                    @if($applicant->tribe)
                        <p class="text-muted mb-0 mt-1">
                            <i class="fas fa-users me-2"></i>Tribe: <strong>{{ $applicant->tribe }}</strong>
                        </p>
                    @endif
                </div>
                <a href="{{ route('admin.applicants.accounts') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Accounts
                </a>
            </div>
        </div>
    </div>

    <!-- Applications Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="fas fa-file-alt text-primary me-2"></i>
                Certificate of Confirmation Applications
            </h5>
        </div>
        <div class="card-body p-0">
            <!-- Desktop View -->
            <div class="table-responsive d-none d-lg-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3 text-center" style="width: 80px;">#</th>
                            <th class="px-4 py-3">Submitted Date</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-center" style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $index => $app)
                        <tr>
                            <td class="px-4 py-3 text-center">
                                <span class="badge bg-secondary rounded-pill">{{ $index + 1 }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar-alt text-muted me-3"></i>
                                    <div>
                                        <div class="fw-semibold">
                                            {{ $app->submitted_at ? $app->submitted_at->format('F d, Y') : 'Not yet submitted' }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $app->submitted_at ? $app->submitted_at->format('h:i A') : '' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $statusConfig = [
                                        'Approved' => ['class' => 'success', 'icon' => 'check-circle'],
                                        'Admin Approval' => ['class' => 'warning', 'icon' => 'clock'],
                                        'Under Review' => ['class' => 'info', 'icon' => 'search'],
                                        'Returned' => ['class' => 'danger', 'icon' => 'exclamation-circle'],
                                        'Draft' => ['class' => 'secondary', 'icon' => 'file'],
                                    ];
                                    $status = $app->coc_status ?? 'Draft';
                                    $config = $statusConfig[$status] ?? ['class' => 'secondary', 'icon' => 'question-circle'];
                                @endphp
                                <span class="badge bg-{{ $config['class'] }} d-inline-flex align-items-center px-3 py-2">
                                    <i class="fas fa-{{ $config['icon'] }} me-2"></i>
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($app->coc_status === 'Approved')
                                    <a href="{{ route('admin.applicants.coc.view', $app->id) }}" 
                                       class="btn btn-primary btn-sm px-3">
                                        <i class="fas fa-eye me-2"></i>View
                                    </a>
                                @else
                                    <button class="btn btn-secondary btn-sm px-3" disabled>
                                        <i class="fas fa-lock me-2"></i>Locked
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="fas fa-inbox fa-3x mb-3 d-block text-black-50"></i>
                                    <p class="mb-0">No COC applications found for this account.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile/Tablet View -->
            <div class="d-lg-none">
                @forelse($applications as $index => $app)
                <div class="border-bottom p-3">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-secondary rounded-pill">Application #{{ $index + 1 }}</span>
                        @php
                            $statusConfig = [
                                'Approved' => ['class' => 'success', 'icon' => 'check-circle'],
                                'Admin Approval' => ['class' => 'warning', 'icon' => 'clock'],
                                'Under Review' => ['class' => 'info', 'icon' => 'search'],
                                'Returned' => ['class' => 'danger', 'icon' => 'exclamation-circle'],
                                'Draft' => ['class' => 'secondary', 'icon' => 'file'],
                            ];
                            $status = $app->coc_status ?? 'Draft';
                            $config = $statusConfig[$status] ?? ['class' => 'secondary', 'icon' => 'question-circle'];
                        @endphp
                        <span class="badge bg-{{ $config['class'] }} d-inline-flex align-items-center">
                            <i class="fas fa-{{ $config['icon'] }} me-1"></i>
                            {{ $status }}
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <div class="text-muted small mb-1">
                            <i class="fas fa-calendar-alt me-2"></i>Submitted Date
                        </div>
                        <div class="fw-semibold">
                            {{ $app->submitted_at ? $app->submitted_at->format('F d, Y h:i A') : 'Not yet submitted' }}
                        </div>
                    </div>

                    <div class="d-grid">
                        @if($app->coc_status === 'Approved')
                            <a href="{{ route('admin.applicants.coc.view', $app->id) }}" 
                               class="btn btn-primary btn-sm">
                                <i class="fas fa-eye me-2"></i>View Application
                            </a>
                        @else
                            <button class="btn btn-secondary btn-sm" disabled>
                                <i class="fas fa-lock me-2"></i>Not Available ({{ $status }})
                            </button>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x mb-3 d-block text-black-50"></i>
                    <p class="text-muted mb-0">No COC applications found for this account.</p>
                </div>
                @endforelse
            </div>
        </div>

        @if($applications->isNotEmpty())
        <div class="card-footer bg-light border-top py-3">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-center text-md-start">
                        <small class="text-muted">Total Applications:</small>
                        <strong class="ms-2">{{ $applications->count() }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <small class="text-muted">Approved:</small>
                        <strong class="ms-2 text-success">
                            {{ $applications->where('coc_status', 'Approved')->count() }}
                        </strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center text-md-end">
                        <small class="text-muted">Pending:</small>
                        <strong class="ms-2 text-warning">
                            {{ $applications->whereNotIn('coc_status', ['Approved'])->count() }}
                        </strong>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease;
    }

    .badge {
        font-weight: 500;
        letter-spacing: 0.3px;
    }

    .card {
        border-radius: 12px;
        overflow: hidden;
    }

    .btn {
        transition: all 0.2s ease;
    }

    .btn:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    @media (max-width: 991.98px) {
        .card-body {
            padding: 0 !important;
        }
    }
</style>
@endsection
