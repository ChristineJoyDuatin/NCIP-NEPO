@extends('layouts.applicant')

@section('title', 'COC History')
@section('page-title', 'COC History')

@section('content')
<div class="coc-history-card shadow-sm border-0 rounded-3">
    <!-- Header -->
    <div class="card-header coc-header">
        <h5 class="mb-0 d-flex align-items-center justify-content-center">
            <i class="fas fa-history me-2"></i> My COC History
        </h5>
    </div>

    <!-- Body -->
    <div class="card-body">
        @if($cocHistory->isEmpty())
            <p class="text-muted text-center py-3">No approved COC forms yet.</p>
        @else
            <div class="table-responsive">
                <table class="table align-middle text-center">
                    <thead class="coc-thead">
                        <tr>
                            <th>#</th>
                            <th>Application No.</th>
                            <th>Status</th>
                            <th>Approved Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cocHistory as $index => $coc)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $coc->id }}</td>
                            <td>
                                <span class="badge bg-success">
                                    {{ $coc->status }}
                                </span>
                            </td>
                            <td>{{ $coc->updated_at->format('M d, Y h:i A') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
/* Main container spacing */
.main {
    padding-top: clamp(1rem, 4vw, 2.5rem) !important; 

    margin-bottom:300px;
}

/* Card container */
.coc-history-card {
    background: #fff;
    margin-top: clamp(0.5rem, 2vw, 1rem) !important;
    margin-left: auto;
    margin-right: auto;
    padding: 0;
    max-width: 1000px;
    width: 95%;
    
}

/* Header */
.coc-header {
    background: linear-gradient(135deg, #c2c4c1 0%, #2d5a2d 100%);
    color: #000000;
    font-size: clamp(1rem, 1.6vw, 1.3rem);
    font-weight: 600;
    padding: clamp(0.6rem, 2vw, 1rem) clamp(0.8rem, 2vw, 1.2rem);
    border-top-left-radius: 0.5rem;
    border-top-right-radius: 0.5rem;
  
}

/* Header text */
.coc-header h5 {
    margin: 0;
    font-size: clamp(1rem, 2vw, 1.3rem);
}

/* Table */
.table {
    width: 100%;
    font-size: clamp(0.75rem, 1.5vw, 1rem);
    border-collapse: collapse;
}
.table th, .table td {
    padding: clamp(0.4rem, 1.5vw, 0.8rem);
    vertical-align: middle;
    word-break: break-word;
}

/* Table head */
.coc-thead {
    background: #f1f9f1;
    font-size: clamp(0.8rem, 1.4vw, 1rem);
}

/* Badge */
.badge {
    font-size: clamp(0.7rem, 1.2vw, 0.9rem);
    border-radius: 12px;
    padding: clamp(0.25rem, 1vw, 0.5rem) clamp(0.5rem, 1.5vw, 0.9rem);
    display: inline-block;
    white-space: nowrap;
}

/* Responsive tweaks */
.table-responsive {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Tablet adjustments */
@media (max-width: 992px) {
    .coc-history-card {
        width: 100%;
    }
    .table th, .table td {
        padding: 0.6rem;
    }
}

/* Mobile adjustments */
@media (max-width: 768px) {
    .coc-header h5 {
        font-size: clamp(0.9rem, 3vw, 1.1rem);
    }
    .table {
        font-size: clamp(0.7rem, 2vw, 0.9rem);
        min-width: 480px; 
    }
}

/* Extra small devices */
@media (max-width: 576px) {
    .table {
        min-width: 400px;
    }
    .badge {
        font-size: 0.7rem;
        padding: 0.3rem 0.6rem;
    }
}
</style>
@endpush
