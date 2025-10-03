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
    <div class="card mb-4 filter-card">
        <div class="card-body">
            <form method="GET" action="{{ route('ip_records.index') }}" id="filterForm">
                <!-- First Row: Search and Basic Filters -->
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-success">Search</label>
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
                        <label class="form-label small fw-bold text-success">Municipality</label>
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
                        <label class="form-label small fw-bold text-success">IP Group</label>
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
                        <label class="form-label small fw-bold text-success">Month</label>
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
                        <label class="form-label small fw-bold text-success">Year</label>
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
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-filter me-1"></i> Apply Filters
                            </button>
                            <button type="button" id="resetFilters" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-redo me-1"></i> Reset
                            </button>
                            <a href="{{ route('ip_records.download', request()->query()) }}" class="btn btn-success btn-sm">
                                <i class="fas fa-download me-1"></i> Export CSV
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('ip_records.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus me-1"></i> Add New Record
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="text-center py-4" style="display: none;">
        <div class="spinner-border text-success" role="status">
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
/* Filter Card Styling */
.filter-card {
    border: 1px solid #3E7B27;
    border-radius: 8px;
}

.filter-card .card-body {
    background-color: #f8fdf6;
}

/* Green Button Styling */
.btn-success-custom {
    background-color: #3E7B27 !important;
    border-color: #3E7B27 !important;
    color: #fff !important;
    font-weight: 500;
}

.btn-success-custom:hover {
    background-color: #2f5f1e !important;
    border-color: #2f5f1e !important;
    color: #fff !important;
}

.btn-success-custom:focus,
.btn-success-custom:active {
    background-color: #2f5f1e !important;
    border-color: #2f5f1e !important;
    box-shadow: 0 0 0 0.2rem rgba(62, 123, 39, 0.25) !important;
}

/* Outline Green Button */
.btn-outline-success-custom {
    border: 1px solid #3E7B27 !important;
    color: #3E7B27 !important;
    background-color: transparent !important;
    font-weight: 500;
}

.btn-outline-success-custom:hover {
    background-color: #3E7B27 !important;
    border-color: #3E7B27 !important;
    color: #fff !important;
}

.btn-outline-success-custom:focus,
.btn-outline-success-custom:active {
    background-color: #3E7B27 !important;
    border-color: #3E7B27 !important;
    color: #fff !important;
    box-shadow: 0 0 0 0.2rem rgba(62, 123, 39, 0.25) !important;
}

/* Form Control Focus */
.form-control:focus,
.form-select:focus {
    border-color: #3E7B27;
    box-shadow: 0 0 0 0.2rem rgba(62, 123, 39, 0.15);
}

/* Label Color */
.text-success {
    color: #3E7B27 !important;
}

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

    function toggleClearButton() {
        if (searchInput.value.trim().length > 0) {
            clearButton.style.display = 'block';
        } else {
            clearButton.style.display = 'none';
        }
    }

    toggleClearButton();
    
    function performSearch() {
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);
        
        loadingSpinner.style.display = 'block';
        tableContainer.style.opacity = '0.6';
        
        const url = '{{ route("ip_records.index") }}?ajax=1&' + params.toString();
        
        fetch(url, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html',
            },
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.text();
        })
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
            tableContainer.innerHTML = `
                <div class="alert alert-danger m-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Error loading results. Please try refreshing the page.
                </div>
            `;
        });
    }

    function updateResultsCount() {
        // Check if there's a "no records" message in the table
        const noRecordsElement = tableContainer.querySelector('td.text-center');
        const hasNoRecords = noRecordsElement && noRecordsElement.textContent.includes('No records found');
        
        // Check if there are actual data rows (not the "no records" row)
        const dataRows = tableContainer.querySelectorAll('tbody tr');
        const hasDataRows = dataRows.length > 0 && !hasNoRecords;
        
        console.log('📊 Debug - No records element:', !!noRecordsElement, 'Has no records:', hasNoRecords, 'Data rows:', dataRows.length, 'Has data rows:', hasDataRows);
        
        if (hasDataRows) {
            // Get count from pagination info
            const paginationInfo = tableContainer.querySelector('.pagination-container .text-muted');
            if (paginationInfo) {
                document.getElementById('resultsCount').innerHTML = `<p class="text-muted small">${paginationInfo.textContent}</p>`;
            } else {
                // Fallback: count the actual data rows
                document.getElementById('resultsCount').innerHTML = `<p class="text-muted small">Showing ${dataRows.length} record(s)</p>`;
            }
        } else {
            document.getElementById('resultsCount').innerHTML = '<p class="text-muted small">No records found</p>';
        }
    }

    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        
        toggleClearButton();
        
        clearTimeout(searchTimeout);
        
        searchTimeout = setTimeout(() => {
            performSearch();
        }, 800);
    });

    clearButton.addEventListener('click', function() {
        searchInput.value = '';
        toggleClearButton();
        performSearch();
    });

    resetButton.addEventListener('click', function() {
        filterForm.reset();
        toggleClearButton();
        performSearch();
    });

    document.querySelectorAll('select[name="municipality"], select[name="ip_group"], select[name="month"], select[name="year"]').forEach(select => {
        select.addEventListener('change', function() {
            performSearch();
        });
    });

    filterForm.addEventListener('submit', function(e) {
        e.preventDefault();
        performSearch();
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.pagination a')) {
            e.preventDefault();
            const url = e.target.closest('a').href;
            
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

    updateResultsCount();
});
</script>
@endsection
