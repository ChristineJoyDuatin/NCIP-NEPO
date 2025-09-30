@extends('layouts.admin')
@section('title', 'COC Application History')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ $applicant->first_name }} {{ $applicant->last_name }} - COC History</h5>
            <a href="{{ route('admin.applicants.accounts') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $index => $app)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $app->submitted_at?->format('M d, Y h:i A') ?? 'Not submitted' }}</td>
                            <td>
                                @php
                                    $badgeClass = match($app->coc_status) {
                                        'Approved' => 'success',
                                        'Admin Approval' => 'warning',
                                        'Under Review' => 'info',
                                        'Returned' => 'danger',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $badgeClass }}">
                                    {{ $app->coc_status ?? 'Draft' }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if($app->coc_status === 'Approved')
                                    <a href="{{ route('admin.applicants.coc.view', $app->id) }}" 
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-secondary" disabled>
                                        <i class="fas fa-lock"></i> Locked
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                No COC applications found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
