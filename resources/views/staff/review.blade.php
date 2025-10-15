@extends('layouts.staff')

@section('title', 'Review Applications')

@section('content')
<div class="container mt-3">

    <!-- Search Bar -->
    <div class="mb-3">
        <div class="input-group">
            <input type="text" class="form-control" id="searchInput" placeholder="Search by name or date..." autocomplete="off">
            <button class="btn btn-outline-secondary" type="button" onclick="clearSearch()">Clear</button>
        </div>
        <small class="text-muted" id="searchStatus"></small>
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
                <!-- Under Review Tab -->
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
                            <tbody>
                                @forelse($underReview as $app)
                                    <tr class="searchable-row">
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

                <!-- Approved Tab -->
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
                            <tbody>
                                @forelse($approved as $app)
                                    <tr class="searchable-row">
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

                <!-- Returned Tab -->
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
                            <tbody>
                                @forelse($returned as $app)
                                    <tr class="searchable-row">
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

<script>
// Store original counts
const originalCounts = {
    underReview: {{ $underReview->count() }},
    approved: {{ $approved->count() }},
    returned: {{ $returned->count() }}
};

// Search function
function searchTable() {
    const input = document.getElementById('searchInput');
    const searchTerm = input.value.toLowerCase().trim();
    const searchStatus = document.getElementById('searchStatus');
    
    console.log('Searching for:', searchTerm);
    
    // Get active tab
    const activeTab = document.querySelector('.tab-pane.active');
    if (!activeTab) {
        console.log('No active tab');
        return;
    }
    
    console.log('Active tab:', activeTab.id);
    
    // Get all searchable rows in active tab
    const rows = activeTab.querySelectorAll('.searchable-row');
    console.log('Total rows:', rows.length);
    
    let visibleCount = 0;
    
    rows.forEach((row, index) => {
        const cells = row.getElementsByTagName('td');
        if (cells.length < 2) return;
        
        const name = cells[0].textContent.toLowerCase();
        const date = cells[1].textContent.toLowerCase();
        
        console.log(`Row ${index}: ${name} | ${date}`);
        
        if (searchTerm === '' || name.includes(searchTerm) || date.includes(searchTerm)) {
            row.style.display = '';
            visibleCount++;
            console.log('  -> SHOWING');
        } else {
            row.style.display = 'none';
            console.log('  -> HIDING');
        }
    });
    
    console.log('Visible rows:', visibleCount);
    
    // Update badge
    const tabId = activeTab.id;
    const badgeId = tabId + 'Count';
    const badge = document.getElementById(badgeId);
    
    if (badge) {
        if (searchTerm === '') {
            badge.textContent = originalCounts[tabId] || visibleCount;
        } else {
            badge.textContent = visibleCount;
        }
    }
    
    // Update status
    if (searchTerm === '') {
        searchStatus.textContent = '';
    } else if (visibleCount === 0) {
        searchStatus.textContent = 'No results found for "' + input.value + '"';
    } else {
        searchStatus.textContent = 'Found ' + visibleCount + ' result(s)';
    }
    
    // Hide empty row
    const emptyRow = activeTab.querySelector('.empty-row');
    if (emptyRow) {
        emptyRow.style.display = 'none';
    }
}

// Clear search
function clearSearch() {
    const input = document.getElementById('searchInput');
    input.value = '';
    searchTable();
    input.focus();
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded!');
    
    const searchInput = document.getElementById('searchInput');
    
    // Add search listener
    searchInput.addEventListener('input', searchTable);
    
    // ESC to clear
    searchInput.addEventListener('keyup', function(e) {
        if (e.key === 'Escape') {
            clearSearch();
        }
    });
    
    // Tab change listener
    document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
        tab.addEventListener('shown.bs.tab', function() {
            console.log('Tab changed');
            searchTable();
        });
    });
    
    console.log('Search ready!');
});
</script>
@endsection
