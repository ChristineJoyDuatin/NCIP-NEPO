@extends('layouts.staff')

@section('title', 'Review Applications')

@section('content')
<div class="container mt-3">

    <!-- Search -->
    <div class="mb-3">
        <input type="text" class="form-control" id="searchInput" placeholder="Search applications by name or date...">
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
                                        <tr data-name="{{ strtolower($app->applicant->full_name ?? '') }}" 
                                            data-date="{{ $app->created_at->format('M d, Y') }}"
                                            data-date-alt="{{ $app->created_at->format('Y-m-d') }}">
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
                                        <tr data-name="{{ strtolower($app->applicant->full_name ?? '') }}" 
                                            data-date="{{ $app->created_at->format('M d, Y') }}"
                                            data-date-alt="{{ $app->created_at->format('Y-m-d') }}">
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
                                        <tr data-name="{{ strtolower($app->applicant->full_name ?? '') }}" 
                                            data-date="{{ $app->created_at->format('M d, Y') }}"
                                            data-date-alt="{{ $app->created_at->format('Y-m-d') }}">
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
// Simple client-side search - No API calls needed!
function performSearch(searchTerm) {
    const search = searchTerm.toLowerCase().trim();
    
    // Get all table bodies
    const tables = ['underReviewBody', 'approvedBody', 'returnedBody'];
    
    tables.forEach(tableId => {
        const tbody = document.getElementById(tableId);
        if (!tbody) return;
        
        const rows = tbody.getElementsByTagName('tr');
        let visibleCount = 0;
        
        // Loop through all rows
        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            
            // Skip if it's an empty message row
            if (row.cells.length === 1 && row.cells[0].getAttribute('colspan')) {
                row.style.display = 'none';
                continue;
            }
            
            // Get the data attributes
            const name = row.getAttribute('data-name') || '';
            const date = row.getAttribute('data-date') || '';
            const dateAlt = row.getAttribute('data-date-alt') || '';
            
            // Check if search term matches name or date
            const matchesName = name.includes(search);
            const matchesDate = date.toLowerCase().includes(search);
            const matchesDateAlt = dateAlt.includes(search);
            
            // Show or hide row
            if (search === '' || matchesName || matchesDate || matchesDateAlt) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        }
        
        // Show "No results" message if no visible rows
        if (visibleCount === 0) {
            // Check if "no results" row already exists
            let noResultsRow = tbody.querySelector('.no-results-row');
            if (!noResultsRow) {
                noResultsRow = document.createElement('tr');
                noResultsRow.className = 'no-results-row';
                noResultsRow.innerHTML = '<td colspan="5" class="text-muted text-center">No matching applications found.</td>';
                tbody.appendChild(noResultsRow);
            }
            noResultsRow.style.display = '';
        } else {
            // Hide "no results" row if it exists
            const noResultsRow = tbody.querySelector('.no-results-row');
            if (noResultsRow) {
                noResultsRow.style.display = 'none';
            }
        }
        
        // Update badge count
        const badgeMap = {
            'underReviewBody': 'underReviewCount',
            'approvedBody': 'approvedCount',
            'returnedBody': 'returnedCount'
        };
        
        const badgeId = badgeMap[tableId];
        if (badgeId) {
            const badge = document.getElementById(badgeId);
            if (badge) {
                badge.textContent = visibleCount;
            }
        }
    });
}

// Debounce function for smooth typing
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func(...args), wait);
    };
}

// Initialize search
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    
    if (!searchInput) {
        console.error('Search input not found!');
        return;
    }
    
    // Create debounced search function
    const debouncedSearch = debounce(function(e) {
        performSearch(e.target.value);
    }, 300);
    
    // Add input event listener
    searchInput.addEventListener('input', debouncedSearch);
    
    // Clear search on ESC key
    searchInput.addEventListener('keyup', function(e) {
        if (e.key === 'Escape') {
            this.value = '';
            performSearch('');
        }
    });
    
    // Reset original counts when page loads
    const underReviewRows = document.querySelectorAll('#underReviewBody tr[data-name]');
    const approvedRows = document.querySelectorAll('#approvedBody tr[data-name]');
    const returnedRows = document.querySelectorAll('#returnedBody tr[data-name]');
    
    document.getElementById('underReviewCount').textContent = underReviewRows.length;
    document.getElementById('approvedCount').textContent = approvedRows.length;
    document.getElementById('returnedCount').textContent = returnedRows.length;
    
    console.log('Search initialized successfully!');
    console.log('Total applications - Under Review:', underReviewRows.length, 
                'Approved:', approvedRows.length, 'Returned:', returnedRows.length);
});

// Optional: Clear search when switching tabs
document.querySelectorAll('.nav-tabs .nav-link').forEach(tab => {
    tab.addEventListener('click', function() {
        const searchInput = document.getElementById('searchInput');
        if (searchInput && searchInput.value) {
            searchInput.value = '';
            performSearch('');
        }
    });
});
</script>
@endsection
