@extends('layouts.applicant')

@section('title', 'Dashboard')
@section('page-title', 'Applicant Dashboard')

@section('content')
<div class="container py-4">
    <!-- Unified container for profile + COC status -->
    <div class="d-flex flex-column flex-lg-row gap-4">

        <!-- Profile Overview -->
        <div class="container-card flex-fill">
            <div class="text-center">
                <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center mx-auto mb-3 shadow"
                     style="width:80px; height:80px;">
                    <i class="fas fa-user fa-2x"></i>
                </div>

                <h5 class="fw-bold mb-1">{{ $user->first_name }} {{ $user->last_name }}</h5>
                <p class="text-muted small mb-4">Applicant</p>

                <div class="table-responsive">
                    <table class="table table-sm table-borderless text-start mx-auto mb-0">
                        <tr>
                            <th class="text-muted">IP Group:</th>
                            <td>{{ $user->tribe ?? ($record->tribe ?? '—') }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">Application Date:</th>
                            <td>{{ $application ? $application->created_at->format('F d, Y') : 'No Application Submitted' }}</td>
                        </tr>
                        <tr>
                            <th class="text-muted">COC Status:</th>
                            <td>
                                @if($application && $application->status === 'Approved')
                                    <span class="badge bg-success shadow-sm">Issued</span>
                                @elseif($application)
                                    <span class="badge bg-secondary shadow-sm">Not Yet Issued</span>
                                @else
                                    <span class="badge bg-secondary shadow-sm">No Application Submitted</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- COC / Application Status -->
        <div class="container-card flex-fill">
            <h5 class="fw-bold text-secondary">
                <i class="fas fa-clipboard-check me-2 text-success"></i> Application Status
            </h5>
            <p class="text-muted small">Track your Certificate of Confirmation application</p>

            <div class="d-flex align-items-center gap-3 flex-wrap mt-3">
                <span class="fw-semibold">Current Status:</span>
                <span class="badge px-3 py-2 rounded-pill shadow-sm
                    @if(!$application) bg-secondary
                    @elseif($application->status === 'Approved') bg-success
                    @elseif($application->status === 'Rejected') bg-danger
                    @else bg-warning text-dark @endif">
                    {{ $application ? $application->status : 'No Application Submitted' }}
                </span>
            </div>

            <div class="mt-4">
                @if($application)
                    <a href="{{ route('applicant.track-status') }}" 
                       class="btn btn-success fw-semibold shadow-sm px-4 py-2" 
                       style="border-radius: 10px;">
                        <i class="fas fa-eye me-2"></i> View Detailed Status
                    </a>
                @else
                    <button class="btn btn-secondary fw-semibold shadow-sm px-4 py-2" 
                            style="border-radius: 10px;" disabled>
                        <i class="fas fa-eye me-2"></i> No Application Yet
                    </button>
                @endif
            </div>

            <div class="mt-3 text-muted small">
                Last updated: {{ now()->format('h:i A, F d, Y') }}
            </div>
        </div>

    </div>
</div>
@endsection
