@extends('layouts.staff')

@section('title', 'Review Applications')

@section('content')
<div class="container mt-3">

    <!-- Search -->
    <div class="mb-3">
        <input type="text" class="form-control" placeholder="Search applications...">
    </div>
    
    <div class="card shadow-sm mb-4">
        <div class="card-body p-3">
            <ul class="nav nav-tabs mb-3">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#underReview">
                        Under Review <span class="badge bg-warning" id="underReviewCount">{{ $underReview->count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#approved">
                        Approved <span class="badge bg-success" id="approvedCount">{{ $approved->count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#returned">
                        Returned <span class="badge bg-danger" id="returnedCount">{{ $returned->count() }}</span>
                    </a>
                </li>
            </ul>

            <div class="tab-content">
                <!-- Under Review -->
                <div id="underReview" class="tab-pane fade show active">
                    <div class="card shadow-sm p-3">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="underReviewBody">
                                @if($underReview->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-muted text-center">No applications under review.</td>
                                    </tr>
                                @else
                                    @foreach($underReview as $app)
                                        <tr>
                                            <td>{{ $app->applicant->full_name ?? 'N/A' }}</td>
                                            <td>{{ $app->created_at->format('M d, Y') }}</td>
                                            <td><span class="badge bg-warning">Under Review</span></td>
                                            <td>{{ $app->remarks ?? '-' }}</td>
                                            <td>
                                                <a href="{{ route('staff.review.show', $app->id) }}" class="btn btn-sm btn-dark">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Approved -->
                <div id="approved" class="tab-pane fade">
                    <div class="card shadow-sm p-3">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="approvedBody">
                                @if($approved->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-muted text-center">No approved applications yet.</td>
                                    </tr>
                                @else
                                    @foreach($approved as $app)
                                        <tr>
                                            <td>{{ $app->applicant->full_name ?? 'N/A' }}</td>
                                            <td>{{ $app->created_at->format('M d, Y') }}</td>
                                            <td><span class="badge bg-success">Approved</span></td>
                                            <td>{{ $app->remarks ?? '-' }}</td>
                                            <td>
                                                <a href="{{ route('staff.review.show', $app->id) }}" class="btn btn-sm btn-dark">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Returned -->
                <div id="returned" class="tab-pane fade">
                    <div class="card shadow-sm p-3">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="returnedBody">
                                @if($returned->isEmpty())
                                    <tr>
                                        <td colspan="5" class="text-muted text-center">No returned applications yet.</td>
                                    </tr>
                                @else
                                    @foreach($returned as $app)
                                        <tr>
                                            <td>{{ $app->applicant->full_name ?? 'N/A' }}</td>
                                            <td>{{ $app->created_at->format('M d, Y') }}</td>
                                            <td><span class="badge bg-danger">Returned</span></td>
                                            <td>{{ $app->remarks ?? '-' }}</td>
                                            <td>
                                                <a href="{{ route('staff.review.show', $app->id) }}" class="btn btn-sm btn-dark">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Function to update application lists
function updateApplicationLists() {
    fetch('{{ route("staff.applications.get-lists") }}', {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        console.log('Updated data:', data); // For debugging
        updateTable('underReviewBody', data.underReview);
        updateTable('approvedBody', data.approved);
        updateTable('returnedBody', data.returned);
        
        // Update badge counts
        document.querySelector('#underReviewCount').textContent = data.underReview.length;
        document.querySelector('#approvedCount').textContent = data.approved.length;
        document.querySelector('#returnedCount').textContent = data.returned.length;
    })
    .catch(error => {
        console.error('Error fetching application lists:', error);
    });
}

function updateTable(tbodyId, applications) {
    const tableBody = document.getElementById(tbodyId);
    if (!tableBody) {
        console.error('Table body not found:', tbodyId);
        return;
    }
    
    tableBody.innerHTML = '';
    
    if (applications.length === 0) {
        const row = document.createElement('tr');
        row.innerHTML = `<td colspan="5" class="text-muted text-center">No applications found.</td>`;
        tableBody.appendChild(row);
        return;
    }
    
    applications.forEach(app => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${app.applicant_name}</td>
            <td>${app.created_at}</td>
            <td><span class="badge bg-${getStatusBadgeColor(app.status)}">${getStatusText(app.status)}</span></td>
            <td>${app.remarks || '-'}</td>
            <td>
                <a href="/staff/review/${app.id}" class="btn btn-sm btn-dark">View</a>
            </td>
        `;
        tableBody.appendChild(row);
    });
}

function getStatusBadgeColor(status) {
    switch(status) {
        case 'approved': return 'success';
        case 'returned': return 'danger';
        default: return 'warning';
    }
}

function getStatusText(status) {
    switch(status) {
        case 'approved': return 'Approved';
        case 'returned': return 'Returned';
        default: return 'Under Review';
    }
}

// Poll for updates every 10 seconds (mas mabilis for testing)
setInterval(updateApplicationLists, 10000);

// Also update when tab is clicked
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.nav-tabs .nav-link');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            setTimeout(updateApplicationLists, 100);
        });
    });
    
    // Initial call after page load
    setTimeout(updateApplicationLists, 1000);
});
</script>
@endsection
