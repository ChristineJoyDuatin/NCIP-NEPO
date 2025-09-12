@extends('layouts.applicant')

@section('title', 'Track Application Status')
@section('page-title', 'Track Application Status')

@section('content')
<div class="track-content">
    <!-- Application Status Overview -->
    <div class="status-overview">
        <div class="status-header">
            <div class="status-title">
                <i class="fas fa-clipboard-list"></i> Track Application Status
            </div>
        </div>
        <div class="status-info">
            <div class="info-item">
                <span class="info-label">Name:</span>
                <span class="info-value">{{ Auth::user()->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Date of Application:</span>
                <span class="info-value">{{ Auth::user()->created_at->format('F d, Y') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Current Handler:</span>
                <span class="info-value">Staff (Committee)</span>
            </div>
            <div class="info-item">
                <span class="info-label">Current Status:</span>
                <div class="status-badge 
                    @if(Auth::user()->coc_status == 'Approved') status-approved 
                    @elseif(Auth::user()->coc_status == 'Rejected') status-rejected 
                    @else status-under-review @endif">
                    <div class="status-indicator 
                        @if(Auth::user()->coc_status == 'Approved') indicator-approved 
                        @elseif(Auth::user()->coc_status == 'Rejected') indicator-rejected 
                        @else indicator-under-review @endif"></div>
                    <span>{{ Auth::user()->coc_status ?? 'Under Review' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Application Progress -->
    <div class="progress-section">
        <div class="progress-title">Application Progress</div>
        <div class="progress-timeline">
            <div class="progress-line"></div>

            <div class="progress-step">
                <div class="step-indicator completed">
                    <i class="fas fa-check"></i>
                </div>
                <div class="step-title">Submitted</div>
                <div class="step-description">Application received</div>
            </div>

            <div class="progress-step">
                <div class="step-indicator {{ Auth::user()->coc_status == 'Approved' ? 'completed' : 'current' }}">
                    2
                </div>
                <div class="step-title">Under Review</div>
                <div class="step-description">Being evaluated</div>
            </div>

            <div class="progress-step">
                <div class="step-indicator {{ Auth::user()->coc_status == 'Approved' ? 'completed' : 'pending' }}">
                    3
                </div>
                <div class="step-title">Approved</div>
                <div class="step-description">Ready for pickup</div>
            </div>
        </div>
    </div>

    <!-- Action Section -->
    @if(Auth::user()->coc_status == 'Rejected')
    <div class="action-section">
        <div class="resubmit-container">
            <div class="resubmit-message">
                <strong>Document Resubmission Required</strong><br>
                The required document you submitted is either incomplete or unclear. 
                Please re-upload a new and updated version.
            </div>
            <form method="POST" action="{{ route('applicant.resubmit') }}" enctype="multipart/form-data">
                @csrf
                <input type="file" name="document" required>
                <button type="submit" class="btn-resubmit">
                    <i class="fas fa-upload"></i> Resubmit
                </button>
            </form>
        </div>
    </div>
    @endif

    <!-- Completion Notice -->
    @if(Auth::user()->coc_status == 'Approved')
    <div class="completion-notice">
        <h3><i class="fas fa-check-circle"></i> Application Approved!</h3>
        <p>
            You may pick up your COC at the NCIP Provincial Office, Cabanatuan City, Nueva Ecija. 
            Please bring the required hard copies of your documents.
        </p>
    </div>
    @endif
</div>
@endsection
