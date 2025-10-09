@extends('layouts.applicant')
@section('title', 'COC History')
@section('page-title', 'COC History')
@section('content')

<style>
:root {
    --primary-green: #3E7B27;
    --primary-green-hover: #2f5f1e;
    --primary-green-light: #f0f7ed;
}

/* Main container spacing */
.main {
    padding-top: clamp(1rem, 4vw, 2.5rem) !important; 
    margin-bottom: 300px;
}

/* Card container */
.coc-history-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    margin-top: clamp(6rem, 8vw, 8rem) !important;
    margin-left: auto;
    margin-right: auto;
    padding: 0;
    max-width: 1000px;
    width: 95%;
    overflow: hidden;
}

/* Header */
.coc-header {
    background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-hover) 100%);
    color: white;
    font-size: clamp(1rem, 1.6vw, 1.3rem);
    font-weight: 600;
    padding: clamp(0.8rem, 2vw, 1.2rem) clamp(1rem, 2vw, 1.5rem);
}

/* Header text */
.coc-header h5 {
    margin: 0;
    font-size: clamp(1rem, 2vw, 1.3rem);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

/* Card body */
.card-body {
    padding: clamp(1rem, 2vw, 1.5rem);
}

/* Custom table */
.custom-table {
    background: white;
    border-radius: 12px;
    overflow: hidden;
}

.custom-table table {
    width: 100%;
    margin: 0;
    font-size: clamp(0.75rem, 1.5vw, 0.95rem);
    border-collapse: collapse;
}

.custom-table thead {
    background: var(--primary-green);
}

.custom-table thead th {
    color: white !important;
    font-weight: 600;
    padding: clamp(0.8rem, 2vw, 1rem) clamp(0.5rem, 1.5vw, 0.8rem);
    font-size: clamp(0.8rem, 1.4vw, 0.95rem);
    border: none;
    text-align: center;
}

.custom-table tbody tr {
    border-bottom: 1px solid #f0f0f0;
    transition: background 0.2s ease;
}

.custom-table tbody tr:hover {
    background: #f8fdf5;
}

.custom-table tbody td {
    padding: clamp(0.8rem, 2vw, 1rem) clamp(0.5rem, 1.5vw, 0.8rem);
    vertical-align: middle;
    text-align: center;
    word-break: break-word;
}

/* Badge styling */
.status-badge {
    background: var(--primary-green-light);
    color: var(--primary-green);
    font-size: clamp(0.7rem, 1.2vw, 0.85rem);
    border-radius: 20px;
    padding: clamp(0.3rem, 1vw, 0.5rem) clamp(0.6rem, 1.5vw, 1rem);
    display: inline-block;
    white-space: nowrap;
    font-weight: 600;
}

/* Empty state */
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
    
    .custom-table tbody td,
    .custom-table thead th {
        padding: 0.6rem;
    }
}

/* Mobile adjustments */
@media (max-width: 768px) {
    .coc-header h5 {
        font-size: clamp(0.9rem, 3vw, 1.1rem);
    }
    
    .custom-table table {
        font-size: clamp(0.7rem, 2vw, 0.9rem);
        min-width: 480px; 
    }
}

/* Extra small devices */
@media (max-width: 576px) {
    .custom-table table {
        min-width: 400px;
    }
    
    .status-badge {
        font-size: 0.7rem;
        padding: 0.3rem 0.6rem;
    }
}
</style>

<div class="coc-history-card">
    <!-- Header -->
    <div class="coc-header">
        <h5>
            <i class="fas fa-history"></i>
            My COC History
        </h5>
    </div>
    
    <!-- Body -->
    <div class="card-body">
        @if($cocHistory->isEmpty())
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <p>No approved COC forms yet.</p>
            </div>
        @else
            <div class="custom-table">
                <div class="table-responsive">
                    <table>
                        <thead>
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
                                <td>
                                    <span style="color: var(--primary-green); font-weight: 600;">
                                        {{ $index + 1 }}
                                    </span>
                                </td>
                                <td class="fw-semibold">{{ $coc->id }}</td>
                                <td>
                                    <span class="status-badge">
                                        {{ $coc->status }}
                                    </span>
                                </td>
                                <td>{{ $coc->updated_at->format('M d, Y h:i A') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
