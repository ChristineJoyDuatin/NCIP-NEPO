@extends('layouts.staff')

@section('title', 'Review Applications')

@section('content')
<div class="container mt-3">

    <!-- DEBUG INFO -->
    <div class="alert alert-info mb-3" id="debugInfo" style="display: none;">
        <strong>Debug Info:</strong>
        <div id="debugContent"></div>
    </div>

    <!-- Search -->
    <div class="mb-3">
        <div class="input-group">
            <input type="text" class="form-control" id="searchInput" placeholder="Search applications by name, date, or remarks...">
            <button class="btn btn-outline-secondary" type="button" id="clearSearch">Clear</button>
            <button class="btn btn-outline-info" type="button" id="toggleDebug">Show Debug</button>
        </div>
        <small class="text-muted">Search Route: {{ route('staff.applications.search') }}</small>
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
// Debug logging helper
let debugMode = false;
const debugLogs = [];

function logDebug(message, data = null) {
    const timestamp = new Date().toLocaleTimeString();
    const logEntry = `[${timestamp}] ${message}`;
    debugLogs.push(logEntry);
    console.log(logEntry, data || '');
    
    if (debugMode) {
        updateDebugDisplay();
    }
}

function updateDebugDisplay() {
    const debugContent = document.getElementById('debugContent');
    if (debugContent) {
        debugContent.innerHTML = debugLogs.slice(-10).join('<br>');
    }
}

// Toggle debug display
document.addEventListener('DOMContentLoaded', function() {
    const toggleDebugBtn = document.getElementById('toggleDebug');
    const debugInfo = document.getElementById('debugInfo');
    
    if (toggleDebugBtn) {
        toggleDebugBtn.addEventListener('click', function() {
            debugMode = !debugMode;
            debugInfo.style.display = debugMode ? 'block' : 'none';
            this.textContent = debugMode ? 'Hide Debug' : 'Show Debug';
            if (debugMode) updateDebugDisplay();
        });
    }
});

// Debounce function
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

// Search function with extensive logging
function searchApplications(searchTerm) {
    logDebug('=== SEARCH INITIATED ===');
    logDebug('Search term:', searchTerm);
    logDebug('Search term length:', searchTerm.length);
    logDebug('Search term trimmed:', searchTerm.trim());
    
    // If empty, reload original lists
    if (!searchTerm.trim()) {
        logDebug('Empty search detected, reloading all lists');
        updateApplicationLists();
        return;
    }

    const searchUrl = `{{ route("staff.applications.search") }}`;
    const fullUrl = `${searchUrl}?search=${encodeURIComponent(searchTerm)}`;
    
    logDebug('Search URL:', fullUrl);
    logDebug('Encoded search term:', encodeURIComponent(searchTerm));

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    logDebug('CSRF Token found:', csrfToken ? 'YES' : 'NO');

    logDebug('Sending fetch request...');
    
    fetch(fullUrl, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken || '',
            'Content-Type': 'application/json'
        },
        credentials: 'same-origin'
    })
    .then(response => {
        logDebug('Response received!');
        logDebug('Response status:', response.status);
        logDebug('Response ok:', response.ok);
        logDebug('Response headers:', JSON.stringify([...response.headers]));
        
        if (!response.ok) {
            return response.text().then(text => {
                logDebug('Error response body:', text);
                throw new Error(`HTTP ${response.status}: ${text}`);
            });
        }
        return response.json();
    })
    .then(data => {
        logDebug('=== RESPONSE DATA RECEIVED ===');
        logDebug('Success:', data.success);
        logDebug('Data keys:', Object.keys(data));
        
        if (data.underReview) {
            logDebug('Under Review count:', data.underReview.length);
            logDebug('Under Review sample:', data.underReview[0]);
        }
        if (data.approved) {
            logDebug('Approved count:', data.approved.length);
        }
        if (data.returned) {
            logDebug('Returned count:', data.returned.length);
        }
        
        if (data.success) {
            logDebug('Updating tables...');
            updateTable('underReviewBody', data.underReview || []);
            updateTable('approvedBody', data.approved || []);
            updateTable('returnedBody', data.returned || []);
            
            // Update badge counts
            document.querySelector('#underReviewCount').textContent = (data.underReview || []).length;
            document.querySelector('#approvedCount').textContent = (data.approved || []).length;
            document.querySelector('#returnedCount').textContent = (data.returned || []).length;
            
            logDebug('Tables updated successfully!');
        } else {
            logDebug('ERROR: Success flag is false');
            logDebug('Error message:', data.error);
            alert('Search failed: ' + (data.error || 'Unknown error'));
        }
    })
    .catch(error => {
        logDebug('=== FETCH ERROR ===');
        logDebug('Error type:', error.name);
        logDebug('Error message:', error.message);
        logDebug('Error stack:', error.stack);
        console.error('Full error object:', error);
        alert('Search error: ' + error.message);
    });
}

// Function to update application lists
function updateApplicationLists() {
    logDebug('=== UPDATING APPLICATION LISTS ===');
    
    const listUrl = '{{ route("staff.applications.get-lists") }}';
    logDebug('List URL:', listUrl);
    
    fetch(listUrl, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => {
        logDebug('List response status:', response.status);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        logDebug('Lists received successfully');
        logDebug('Under Review:', data.underReview?.length || 0);
        logDebug('Approved:', data.approved?.length || 0);
        logDebug('Returned:', data.returned?.length || 0);
        
        if (data.success) {
            updateTable('underReviewBody', data.underReview);
            updateTable('approvedBody', data.approved);
            updateTable('returnedBody', data.returned);
            
            document.querySelector('#underReviewCount').textContent = data.underReview.length;
            document.querySelector('#approvedCount').textContent = data.approved.length;
            document.querySelector('#returnedCount').textContent = data.returned.length;
        }
    })
    .catch(error => {
        logDebug('ERROR updating lists:', error.message);
        console.error('Error fetching application lists:', error);
    });
}

// Update table with data
function updateTable(tbodyId, applications) {
    logDebug(`Updating table: ${tbodyId}`);
    logDebug(`Applications count: ${applications?.length || 0}`);
    
    const tableBody = document.getElementById(tbodyId);
    if (!tableBody) {
        logDebug(`ERROR: Table body not found: ${tbodyId}`);
        return;
    }
    
    tableBody.innerHTML = '';
    
    if (!applications || applications.length === 0) {
        logDebug(`No applications for ${tbodyId}`);
        const row = document.createElement('tr');
        row.innerHTML = `<td colspan="5" class="text-muted text-center">No applications found.</td>`;
        tableBody.appendChild(row);
        return;
    }
    
    logDebug(`Adding ${applications.length} rows to ${tbodyId}`);
    
    applications.forEach((app, index) => {
        logDebug(`Row ${index}:`, app);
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
    
    logDebug(`Table ${tbodyId} updated with ${applications.length} rows`);
}

function getStatusBadgeColor(status) {
    if (!status) return 'secondary';
    const statusLower = status.toLowerCase();
    if (statusLower.includes('approved')) return 'success';
    if (statusLower.includes('returned')) return 'danger';
    return 'warning';
}

function getStatusText(status) {
    if (!status) return 'Unknown';
    const statusLower = status.toLowerCase();
    if (statusLower.includes('approved')) return 'Approved';
    if (statusLower.includes('returned')) return 'Returned';
    if (statusLower.includes('review')) return 'Under Review';
    return status;
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    logDebug('=== PAGE LOADED ===');
    logDebug('Current URL:', window.location.href);
    
    const searchInput = document.getElementById('searchInput');
    const clearBtn = document.getElementById('clearSearch');
    
    if (!searchInput) {
        logDebug('ERROR: Search input not found!');
        return;
    }
    
    logDebug('Search input found, attaching listeners');
    
    // Debounced search
    const debouncedSearch = debounce(function(e) {
        logDebug('Input event triggered');
        searchApplications(e.target.value);
    }, 500);
    
    searchInput.addEventListener('input', debouncedSearch);
    
    // Clear button
    if (clearBtn) {
        clearBtn.addEventListener('click', function() {
            logDebug('Clear button clicked');
            searchInput.value = '';
            updateApplicationLists();
        });
    }
    
    // ESC key to clear
    searchInput.addEventListener('keyup', function(e) {
        if (e.key === 'Escape') {
            logDebug('ESC pressed, clearing search');
            this.value = '';
            updateApplicationLists();
        }
    });

    // Tab switching
    const tabs = document.querySelectorAll('.nav-tabs .nav-link');
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            logDebug('Tab clicked, clearing search');
            searchInput.value = '';
            setTimeout(updateApplicationLists, 100);
        });
    });
    
    // Initial load
    logDebug('Performing initial load...');
    setTimeout(updateApplicationLists, 1000);
});
</script>
@endsection
