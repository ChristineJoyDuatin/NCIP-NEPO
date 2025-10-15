@extends('layouts.staff')

@section('title', 'Review Applications')

@section('content')
<div class="container mt-3">

    <!-- Modern Search Bar -->
    <div class="mb-4">
        <div class="search-container">
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="text-muted" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                    </svg>
                </span>
                <input type="text" 
                       class="form-control border-start-0 border-end-0 ps-0" 
                       id="searchInput" 
                       placeholder="Search applications by name or date..." 
                       autocomplete="off"
                       style="box-shadow: none;">
                <button class="btn btn-light border-start-0" type="button" onclick="clearSearch()" title="Clear search">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="text-muted" viewBox="0 0 16 16">
                        <path d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8 2.146 2.854Z"/>
                    </svg>
                </button>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-2 px-1">
                <small class="text-success fw-medium" id="searchStatus"></small>
                <small class="text-muted">Press ESC to clear</small>
            </div>
        </div>
    </div>

    <style>
        .search-container {
            max-width: 700px;
            margin: 0 auto;
        }
        
        .search-container .input-group {
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }
        
        .search-container .input-group:focus-within {
            border-color: #4CAF50;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }
        
        .search-container .form-control {
            border: none;
            padding: 0.75rem 0.5rem;
            font-size: 0.95rem;
        }
        
        .search-container .form-control:focus {
            box-shadow: none;
        }
        
        .search-container .input-group-text {
            border: none;
            padding: 0.75rem 0.75rem 0.75rem 1rem;
        }
        
        .search-container .btn-light {
            border: none;
            background: transparent;
            padding: 0.75rem 1rem;
            transition: background-color 0.2s;
        }
        
        .search-container .btn-light:hover {
            background-color: #f5f5f5;
        }
        
        .search-container .btn-light:active {
            background-color: #eeeeee;
        }
        
        #searchStatus {
            animation: fadeIn 0.3s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    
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
