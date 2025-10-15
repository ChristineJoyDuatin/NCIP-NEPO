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
            <ul class="nav nav-tabs mb-3" id="applicationTabs">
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
                                @forelse($underReview as $app)
                                    <tr class="application-row" 
                                        data-name="{{ strtolower($app->applicant->full_name ?? 'n/a') }}" 
                                        data-date="{{ strtolower($app->created_at->format('M d, Y')) }}"
                                        data-date-alt="{{ $app->created_at->format('Y-m-d') }}">
                                        <td>{{ $app->applicant->full_name ?? 'N/A' }}</td>
                                        <td>{{ $app->created_at->format('M d, Y') }}</td>
                                        <td><span class="badge bg-warning">Under Review</span></td>
                                        <td>{{ $app->remarks ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('staff.review.show', $app->id) }}" class="btn btn-sm btn-dark">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="5" class="text-muted text-center">No applications under review.</td>
                                    </tr>
                                @endforelse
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
                                @forelse($approved as $app)
                                    <tr class="application-row" 
                                        data-name="{{ strtolower($app->applicant->full_name ?? 'n/a') }}" 
                                        data-date="{{ strtolower($app->created_at->format('M d, Y')) }}"
                                        data-date-alt="{{ $app->created_at->format('Y-m-d') }}">
                                        <td>{{ $app->applicant->full_name ?? 'N/A' }}</td>
                                        <td>{{ $app->created_at->format('M d, Y') }}</td>
                                        <td><span class="badge bg-success">Approved</span></td>
                                        <td>{{ $app->remarks ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('staff.review.show', $app->id) }}" class="btn btn-sm btn-dark">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="5" class="text-muted text-center">No approved applications yet.</td>
                                    </tr>
                                @endforelse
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
                                @forelse($returned as $app)
                                    <tr class="application-row" 
                                        data-name="{{ strtolower($app->applicant->full_name ?? 'n/a') }}" 
                                        data-date="{{ strtolower($app->created_at->format('M d, Y')) }}"
                                        data-date-alt="{{ $app->created_at->format('Y-m-d') }}">
                                        <td>{{ $app->applicant->full_name ?? 'N/A' }}</td>
                                        <td>{{ $app->created_at->format('M d, Y') }}</td>
                                        <td><span class="badge bg-danger">Returned</span></td>
                                        <td>{{ $app->remarks ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('staff.review.show', $app->id) }}" class="btn btn-sm btn-dark">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="empty-row">
                                        <td colspan="5" class="text-muted text-center">No returned applications yet.</td>
                                    </tr>
                                @endforelse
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
// Get the currently active tab
function getActiveTabBody() {
    const activeTab = document.querySelector('.tab-pane.active');
    if (activeTab) {
        return activeTab.querySelector('tbody');
    }
    return null;
}

// Perform search on current active tab only
function performSearch(searchTerm) {
    console.log('Searching for:', searchTerm);
    const search = searchTerm.toLowerCase().trim();
    
    // Get currently active tab's tbody
    const activeBody = getActiveTabBody();
    if (!activeBody) {
        console.log('No active tab body found');
        return;
    }
    
    const rows = activeBody.querySelectorAll('.application-row');
    let visibleCount = 0;
    
    console.log('Found rows:', rows.length);
    
    // Loop through application rows
    rows.forEach(row => {
        const name = row.getAttribute('data-name') || '';
        const date = row.getAttribute('data-date') || '';
        const dateAlt = row.getAttribute('data-date-alt') || '';
        
        console.log('Checking row - Name:', name, 'Date:', date);
        
        // Check if search term matches
        const matchesName = name.includes(search);
        const matchesDate = date.includes(search);
        const matchesDateAlt = dateAlt.includes(search);
        const matches = matchesName || matchesDate || matchesDateAlt;
        
        // Show or hide row
        if (search === '' || matches) {
            row.style.display = '';
            visibleCount++;
            console.log('Showing row:', name);
        } else {
            row.style.display = 'none';
            console.log('Hiding row:', name);
        }
    });
    
    console.log('Visible count:', visibleCount);
    
    // Handle empty rows
    const emptyRows = activeBody.querySelectorAll('.empty-row');
    emptyRows.forEach(row => row.style.display = 'none');
    
    // Show "no results" message if needed
    let noResultsRow = activeBody.querySelector('.no-results-row');
    
    if (visibleCount === 0 && search !== '') {
        if (!noResultsRow) {
            noResultsRow = document.createElement('tr');
            noResultsRow.className = 'no-results-row';
            noResultsRow.innerHTML = '<td colspan="5" class="text-muted text-center">No matching applications found for "' + searchTerm + '"</td>';
            activeBody.appendChild(noResultsRow);
        } else {
            noResultsRow.style.display = '';
            noResultsRow.innerHTML = '<td colspan="5" class="text-muted text-center">No matching applications found for "' + searchTerm + '"</td>';
        }
    } else if (noResultsRow) {
        noResultsRow.style.display = 'none';
    }
    
    // Update badge count for active tab
    const activeTabLink = document.querySelector('.nav-link.active');
    if (activeTabLink) {
        const badge = activeTabLink.querySelector('.badge');
        if (badge) {
            const originalCount = badge.getAttribute('data-original-count');
            if (search === '') {
                badge.textContent = originalCount || visibleCount;
            } else {
                badge.textContent = visibleCount;
            }
        }
    }
}

// Debounce function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func(...args), wait);
    };
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, initializing search...');
    
    const searchInput = document.getElementById('searchInput');
    
    if (!searchInput) {
        console.error('Search input not found!');
        return;
    }
    
    // Store original counts in badges
    document.querySelectorAll('.nav-link .badge').forEach(badge => {
        badge.setAttribute('data-original-count', badge.textContent);
    });
    
    // Create debounced search
    const debouncedSearch = debounce(function(e) {
        performSearch(e.target.value);
    }, 300);
    
    // Add input listener
    searchInput.addEventListener('input', debouncedSearch);
    
    // ESC to clear
    searchInput.addEventListener('keyup', function(e) {
        if (e.key === 'Escape') {
            this.value = '';
            performSearch('');
        }
    });
    
    // When tab is clicked, perform search again on new tab
    document.querySelectorAll('.nav-link').forEach(tab => {
        tab.addEventListener('shown.bs.tab', function() {
            console.log('Tab switched');
            const currentSearch = searchInput.value;
            if (currentSearch) {
                // Small delay to ensure tab content is rendered
                setTimeout(() => performSearch(currentSearch), 100);
            }
        });
    });
    
    console.log('Search initialized!');
});
</script>
@endsection
