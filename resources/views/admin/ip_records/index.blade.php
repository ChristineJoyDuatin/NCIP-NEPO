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
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-header bg-white border-bottom border-success py-3">
            <h6 class="mb-0 text-success fw-bold">
                <i class="fas fa-filter me-2"></i>Filter Records
            </h6>
        </div>
        <div class="card-body bg-light">
            <form method="GET" action="{{ route('ip_records.index') }}" id="filterForm">
                <!-- Filter Inputs -->
                <div class="row g-3 mb-3">
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-semibold text-dark">Search</label>
                        <div class="search-container">
                            <input type="text" name="search" id="searchInput" 
                                   placeholder="Name, address, or IP group" 
                                   value="{{ request('search') }}" 
                                   class="form-control form-control-sm" autocomplete="off">
                            <button type="button" id="clearSearch" class="btn btn-sm text-muted" style="display: none;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    </div>
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label small fw-semibold text-dark">Municipality</label>
                        <select name="municipality" class="form-select form-select-sm">
                            <option value="">All</option>
                            @foreach($municipalities as $municipality)
                                <option value="{{ $municipality }}" {{ request('municipality') == $municipality ? 'selected' : '' }}>
                                    {{ $municipality }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label small fw-semibold text-dark">IP Group</label>
                        <select name="ip_group" class="form-select form-select-sm">
                            <option value="">All</option>
                            @foreach($ipGroups as $group)
                                <option value="{{ $group }}" {{ request('ip_group') == $group ? 'selected' : '' }}>
                                    {{ $group }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label small fw-semibold text-dark">Month</label>
                        <select name="month" class="form-select form-select-sm">
                            <option value="">All Months</option>
                            @foreach(range(1, 12) as $month)
                                <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                                    {{ DateTime::createFromFormat('!m', $month)->format('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-4">
                        <label class="form-label small fw-semibold text-dark">Year</label>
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


                <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fas fa-filter me-1"></i> Apply Filters
                        </button>
                        <button type="button" id="resetFilters" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-redo me-1"></i> Reset
                        </button>

                        <button type="button" id="exportCsv" class="btn btn-success btn-sm">
                            <i class="fas fa-download me-1"></i> Export CSV
                        </button>
                    </div>
                    <div>
                        <a href="{{ route('ip_records.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus me-1"></i> Add New Record
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <div id="loadingSpinner" class="text-center py-4" style="display: none;">
        <div class="spinner-border text-success" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2 text-muted">Searching records...</p>
    </div>


    <div id="resultsCount" class="mb-3">
        @if($records->total() > 0)
            <p class="text-muted small">Showing {{ $records->firstItem() }} to {{ $records->lastItem() }} of {{ $records->total() }} records</p>
        @endif
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div id="tableContainer">
                @include('admin.ip_records.partials.table')
            </div>
        </div>
    </div>
</div>

<style>

:root {
    --green-primary: #3E7B27;
    --green-hover: #2f5f1e;
}


.btn-success {
    background-color: var(--green-primary);
    border-color: var(--green-primary);
}

.btn-success:hover,
.btn-success:focus,
.btn-success:active {
    background-color: var(--green-hover);
    border-color: var(--green-hover);
}

.btn-outline-success {
    color: var(--green-primary);
    border-color: var(--green-primary);
}

.btn-outline-success:hover,
.btn-outline-success:focus,
.btn-outline-success:active {
    background-color: var(--green-primary);
    border-color: var(--green-primary);
    color: white;
}


.form-control:focus,
.form-select:focus {
    border-color: var(--green-primary);
    box-shadow: 0 0 0 0.2rem rgba(62, 123, 39, 0.25);
}


.text-success,
.border-success {
    color: var(--green-primary) !important;
    border-color: var(--green-primary) !important;
}


.search-container {
    position: relative;
    display: block;
    width: 100%;
}

.search-container .form-control {
    padding-right: 35px; 
    width: 100%;
}

#clearSearch {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #6c757d;
    cursor: pointer;
    font-size: 14px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    z-index: 5;
    text-decoration: none !important;
}

#clearSearch:hover {
    background: #f0f0f0;
    color: #666;
    text-decoration: none !important;
}

#clearSearch:focus {
    outline: none;
    box-shadow: none;
}

.ip-table {
    margin: 0;
    width: 100%;
}

.ip-table thead th {
    background-color: var(--green-primary);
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


.spinner-border.text-success {
    color: var(--green-primary) !important;
}

.btn-loading {
    position: relative;
    pointer-events: none;
}

.btn-loading .btn-text {
    visibility: hidden;
}

.btn-loading::after {
    content: "";
    position: absolute;
    width: 16px;
    height: 16px;
    top: 50%;
    left: 50%;
    margin-left: -8px;
    margin-top: -8px;
    border: 2px solid #ffffff;
    border-radius: 50%;
    border-right-color: transparent;
    animation: spinner 0.75s linear infinite;
}

@keyframes spinner {
    to {
        transform: rotate(360deg);
    }
}


.position-relative {
    position: relative !important;
}


.card-body .position-relative {
    position: relative !important;
    overflow: visible !important;
}

.col-lg-3 .position-relative {
    position: relative;
    overflow: visible;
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
    const exportCsvButton = document.getElementById('exportCsv');
    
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
        const noRecordsElement = tableContainer.querySelector('td.text-center');
        const hasNoRecords = noRecordsElement && noRecordsElement.textContent.includes('No records found');
        
        const dataRows = tableContainer.querySelectorAll('tbody tr');
        const hasDataRows = dataRows.length > 0 && !hasNoRecords;
        
        if (hasDataRows) {
            const paginationInfo = tableContainer.querySelector('.pagination-container .text-muted');
            if (paginationInfo) {
                document.getElementById('resultsCount').innerHTML = `<p class="text-muted small">${paginationInfo.textContent}</p>`;
            } else {
                document.getElementById('resultsCount').innerHTML = `<p class="text-muted small">Showing ${dataRows.length} record(s)</p>`;
            }
        } else {
            document.getElementById('resultsCount').innerHTML = '<p class="text-muted small">No records found</p>';
        }
    }

    // ✅ FIXED: Export CSV with current filters
    function exportToCSV() {
        const formData = new FormData(filterForm);
        const params = new URLSearchParams(formData);
        
        // Show loading state on export button
        const originalText = exportCsvButton.innerHTML;
        exportCsvButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Exporting...';
        exportCsvButton.disabled = true;
        
        // Create download URL with current filters
        const downloadUrl = '{{ route("ip_records.download") }}?' + params.toString();
        
        console.log('Exporting with filters:', params.toString());
        
        // Create temporary link to trigger download
        const link = document.createElement('a');
        link.href = downloadUrl;
        link.target = '_blank';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Restore button state after a short delay
        setTimeout(() => {
            exportCsvButton.innerHTML = originalText;
            exportCsvButton.disabled = false;
        }, 2000);
    }

    // Event Listeners
    searchInput.addEventListener('input', function() {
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

    // ✅ FIXED: Add event listener for export button
    exportCsvButton.addEventListener('click', exportToCSV);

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
