@extends('layouts.staff')

@section('title', 'Review Applications')

@section('content')
<div class="container mt-3">

    <!-- Search -->
    <div class="mb-3">
        <input type="text" class="form-control" id="searchInput" placeholder="Search applications by name, date, or remarks...">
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
// Debounce function to limit API calls
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Search function
function searchApplications(searchTerm) {
    console.log('Searching for:', searchTerm);
    
    // If empty, reload original lists
    if (!searchTerm.trim()) {
        console.log('Empty search, reloading lists');
        updateApplicationLists();
        return;
    }

    const searchUrl = `{{ route("staff.applications.search") }}`;
    console.log('Fetching from:', searchUrl);

    fetch(`${searchUrl}?search=${encodeURIComponent(searchTerm)}`, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Search results received:', data);
        
        if (data.success) {
            // Update tables with search results
            updateTable('underReviewBody', data.underReview || []);
            updateTable('approvedBody', data.approved || []);
            updateTable('returnedBody', data.returned || []);
            
            // Update badge counts
            document.querySelector('#underReviewCount').textContent = (data.underReview || []).length;
            document.querySelector('#approvedCount').textContent = (data.approved || []).length;
            document.querySelector('#returnedCount').textContent = (data.returned || []).length;
        } else {
            console.error('Search failed:', data.error);
            alert('Search failed: ' + (data.error || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error searching applications:', error);
        alert('Error searching: ' + error.message);
    });
}

// Function to update application lists
function updateApplicationLists() {
    console.log('Updating application lists...');
    
    fetch('{{ route("staff.applications.get-lists") }}', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        console.log('Lists updated:', data);
        
        if (data.success) {
            updateTable('underReviewBody', data.underReview);
            updateTable('approvedBody', data.approved);
            updateTable('returnedBody', data.returned);
            
            // Update badge counts
            document.querySelector('#underReviewCount').textContent = data.underReview.length;
            document.querySelector('#approvedCount').textContent = data.approved.length;
            document.querySelector('#returnedCount').textContent = data.returned.length;
        }
    })
    .catch(error => {
        console.error('Error fetching application lists:', error);
    });
}

// Update table with data
function updateTable(tbodyId, applications) {
    const tableBody = document.getElementById(tbodyId);
    if (!tableBody) {
        console.error('Table body not found:', tbodyId);
        return;
    }
    
    tableBody.innerHTML = '';
    
    if (!applications || applications.length === 0) {
        const row = document.createElement('tr');
        row.innerHTML = `<td colspan="5" class="text-muted text-center">No applications found.</td>`;
        tableBody.appendChild(row);
        return;
    }
    
    applications.forEach(app => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${app.applicant_name || 'N/A'}</td>
            <td>${app.created_at || 'N/A'}</td>
            <td><span class="badge bg-${getStatusBadgeColor(app.status)}">${getStatusText(app.status)}</span></td>
            <td>${app.remarks || '-'}</td>
            <td>
                <a href="/staff/review/${app.id}" class="btn btn-sm btn-dark">View</a>
            </td>
        `;
        tableBody.appendChild(row);
    });
}

// Get status badge color
function getStatusBadgeColor(status) {
    if (!status) return 'secondary';
    
    const statusLower = status.toLowerCase();
    if (statusLower.includes('approved')) return 'success';
    if (statusLower.includes('returned')) return 'danger';
    return 'warning';
}

// Get status text
function getStatusText(status) {
    if (!status) return 'Unknown';
    
    const statusLower = status.toLowerCase();
    if (statusLower.includes('approved')) return 'Approved';
    if (statusLower.includes('returned')) return 'Returned';
    if (statusLower.includes('review')) return 'Under Review';
    return status;
}

// Initialize when page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, initializing search...');
    
    const searchInput = document.getElementById('searchInput');
    
    if (!searchInput) {
        console.error('Search input not found!');
        return;
    }
    
    // Debounced search function (500ms delay)
    const debouncedSearch = debounce(function(e) {
        searchApplications(e.target.value);
    }, 500);
    
    // Add event listener for search input
    searchInput.addEventListener('input', debouncedSearch);
    
    // Clear search and reload when ESC is pressed or input is cleared
    searchInput.addEventListener('keyup', function(e) {
        if (e.key === 'Escape' || this.value === '') {
            this.value = '';
            updateApplicationLists();
        }
    });

    // Clear search when switching tabs
    const tabs = document.querySelectorAll('.nav-tabs .nav-link');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            searchInput.value = '';
            setTimeout(updateApplicationLists, 100);
        });
    });
    
    // Initial load
    setTimeout(updateApplicationLists, 1000);
});

// Poll for updates every 30 seconds (only when not searching)
setInterval(() => {
    const searchInput = document.getElementById('searchInput');
    if (searchInput && !searchInput.value.trim()) {
        updateApplicationLists();
    }
}, 30000);
</script>
@endsection
