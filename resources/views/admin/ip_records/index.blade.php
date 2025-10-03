@extends('layouts.admin')

@section('title', 'IP Records')

@section('content')
<div class="main">
    <!-- Flash Success -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filters Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('ip_records.index') }}" id="filterForm">
                <!-- First Row: Search and Basic Filters -->
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Search</label>
                        <div class="search-container position-relative">
                            <input type="text" name="search" id="searchInput" 
                                   placeholder="Name, address, or IP group" 
                                   value="{{ request('search') }}" 
                                   class="form-control form-control-sm" autocomplete="off">
                            <button type="button" id="clearSearch" class="btn btn-sm btn-link text-muted position-absolute end-0 top-50 translate-middle-y me-2" style="display: none;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Municipality</label>
                        <select name="municipality" class="form-select form-select-sm">
                            <option value="">All</option>
                            @foreach($municipalities as $municipality)
                                <option value="{{ $municipality }}" {{ request('municipality') == $municipality ? 'selected' : '' }}>
                                    {{ $municipality }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">IP Group</label>
                        <select name="ip_group" class="form-select form-select-sm">
                            <option value="">All</option>
                            @foreach($ipGroups as $group)
                                <option value="{{ $group }}" {{ request('ip_group') == $group ? 'selected' : '' }}>
                                    {{ $group }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Month</label>
                        <select name="month" class="form-select form-select-sm">
                            <option value="">All Months</option>
                            @foreach(range(1, 12) as $month)
                                <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $month)->format('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold">Year</label>
                        <select name="year" class="form-select form-select-sm">
                            <option value="">All Years</option>
                            @foreach($years as $year)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Second Row: Action Buttons -->
                <div class="row g-2 align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-filter me-1"></i> Apply Filters
                            </button>
                            <button type="button" id="resetFilters" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-redo me-1"></i> Reset
                            </button>
                            <button type="submit" formaction="{{ route('ip_records.download') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-download me-1"></i> Export CSV
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('ip_records.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> Add New Record
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="text-center py-4" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2 text-muted">Searching records...</p>
    </div>

    <!-- Results Count -->
    <div id="resultsCount" class="mb-3">
        @if($records->total() > 0)
            <p class="text-muted small">Showing {{ $records->firstItem() }} to {{ $records->lastItem() }} of {{ $records->total() }} records</p>
        @endif
    </div>

    <!-- Table Container -->
    <div class="card">
        <div class="card-body p-0">
            <div id="tableContainer">
                @include('admin.ip_records.partials.table')
            </div>
        </div>
    </div>
</div>

<style>
.search-container {
    position: relative;
}

.search-clear-btn {
    background: none;
    border: none;
    padding: 0;
    width: 20px;
    height: 20px;
}

.search-clear-btn:hover {
    background: #f8f9fa;
    border-radius: 50%;
}

/* Table styling */
.ip-table {
    margin: 0;
    width: 100%;
}

.ip-table thead th {
    background-color: #3E7B27;
    color: #fff;
    font-weight: 600;
    padding: 12px 8px;
    border: none;
    font-size: 0.875rem;
}

.ip-table tbody td {
    padding: 10px 8px;
    vertical-align: middle;
    font-size: 0.875rem;
}

.ip-table .btn-action-dots {
    border: none;
    background: none;
    color: #6c757d;
    padding: 4px 8px;
}

.ip-table .btn-action-dots:hover {
    background: #f8f9fa;
    border-radius: 4px;
}

/* Responsive design */
@media (max-width: 768px) {
    .card-body .row {
        margin-bottom: 0.5rem;
    }
    
    .card-body .col-md-3,
    .card-body .col-md-2 {
        margin-bottom: 0.5rem;
    }
    
    .d-flex.gap-2 {
        flex-wrap: wrap;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const clearButton = document.getElementById('clearSearch');
    const filterForm = document.getElementById('filterForm');
    const tableContainer = document.getElementById('tableContainer');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const resetButton = document.getElementById('resetFilters');
    
    let searchTimeout;

    // Show/hide clear button based on input content
    function toggleClearButton() {
        if (searchInput.value.trim().length > 0) {
            clearButton.style.display = 'block';
        } else {
            clearButton.style.display = 'none';
        }
    }

    // Initialize clear button visibility
    toggleClearButton();
    
    // AJAX Search function
    function performSearch() {
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);
        
        // Debug: log the parameters
        console.log('🔍 Search parameters:', params.toString());
        
        // Show loading spinner
        loadingSpinner.style.display = 'block';
        tableContainer.style.opacity = '0.6';
        
        // Add AJAX parameter to URL
        const url = '{{ route("ip_records.index") }}?ajax=1&' + params.toString();
        
        console.log('📡 Making AJAX request to:', url);
        
        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html',
            },
        })
        .then(response => {
            console.log('📥 Response status:', response.status, response.statusText);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text();
        })
        .then(html => {
            console.log('✅ Received HTML response, length:', html.length);
            console.log('📄 Response content:', html.substring(0, 200) + '...');
            
            tableContainer.innerHTML = html;
            loadingSpinner.style.display = 'none';
            tableContainer.style.opacity = '1';
            
            // Update results count
            updateResultsCount();
        })
        .catch(error => {
            console.error('❌ AJAX Error:', error);
            loadingSpinner.style.display = 'none';
            tableContainer.style.opacity = '1';
            tableContainer.innerHTML = `
                <div class="alert alert-danger m-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error loading results. Please try refreshing the page.
                    <br><small>Error: ${error.message}</small>
                </div>
            `;
        });
    }

    // Update results count
    function updateResultsCount() {
        const rows = tableContainer.querySelectorAll('tbody tr');
        const hasNoRecords = tableContainer.querySelector('.text-muted') !== null;
        
        console.log('📊 Results count - Rows:', rows.length, 'Has no records:', hasNoRecords);
        
        if (hasNoRecords || rows.length === 0) {
            document.getElementById('resultsCount').innerHTML = '<p class="text-muted small">No records found</p>';
        } else {
            document.getElementById('resultsCount').innerHTML = `<p class="text-muted small">Showing ${rows.length} record(s)</p>`;
        }
    }

    // Real-time search with debouncing
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        console.log('⌨️ Input changed:', query);
        
        // Update clear button visibility
        toggleClearButton();
        
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        // Set new timeout for search (800ms delay)
        searchTimeout = setTimeout(() => {
            performSearch();
        }, 800);
    });

    // Clear button click handler
    clearButton.addEventListener('click', function() {
        console.log('🧹 Clear button clicked');
        searchInput.value = '';
        toggleClearButton();
        performSearch();
    });

    // Reset filters
    resetButton.addEventListener('click', function() {
        console.log('🔄 Reset filters clicked');
        // Clear all form inputs
        filterForm.reset();
        toggleClearButton();
        performSearch();
    });

    // Filter changes (municipality, ip_group, month, year)
    document.querySelectorAll('select[name="municipality"], select[name="ip_group"], select[name="month"], select[name="year"]').forEach(select => {
        select.addEventListener('change', function() {
            console.log('⚙️ Filter changed:', this.name, '=', this.value);
            performSearch();
        });
    });

    // Form submit handler - prevent default and use AJAX
    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        console.log('📝 Form submitted');
        performSearch();
    });

    // Handle pagination clicks (for AJAX pagination)
    document.addEventListener('click', function(e) {
        if (e.target.closest('.pagination a')) {
            e.preventDefault();
            const url = e.target.closest('a').href;
            console.log('🔗 Pagination clicked:', url);
            
            loadingSpinner.style.display = 'block';
            tableContainer.style.opacity = '0.6';
            
            fetch(url + '&ajax=1', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                }
            })
            .then(response => response.text())
            .then(html => {
                tableContainer.innerHTML = html;
                loadingSpinner.style.display = 'none';
                tableContainer.style.opacity = '1';
                updateResultsCount();
            })
            .catch(error => {
                console.error('Error:', error);
                loadingSpinner.style.display = 'none';
                tableContainer.style.opacity = '1';
            });
        }
    });

    // Initial results count
    updateResultsCount();
    
    // Test if AJAX is working on page load
    console.log('🚀 Page loaded, initial state check complete');
});
</script>
@endsection
