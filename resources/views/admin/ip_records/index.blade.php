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

    <!-- Filters / Search / Download / Add New -->
    <div class="filters mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2 w-100">
        <!-- Left: Search, Filters, Download -->
        <form method="GET" action="{{ route('ip_records.index') }}" id="filterForm" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
            <div class="search-container" style="position: relative; min-width: 180px; flex: 1;">
                <input type="text" name="search" id="searchInput" placeholder="Search by name, address, or IP group" value="{{ request('search') }}" class="form-control" autocomplete="off">
                <button type="button" id="clearSearch" class="search-clear-btn" style="display: none;">
                    <i class="fas fa-times"></i>
                </button>
                <div id="searchSuggestions" class="search-suggestions"></div>
            </div>

            <select name="municipality" class="form-select" style="min-width: 160px; flex: 1;">
                <option value="">All Municipalities</option>
                @foreach($municipalities as $municipality)
                    <option value="{{ $municipality }}" {{ request('municipality') == $municipality ? 'selected' : '' }}>
                        {{ $municipality }}
                    </option>
                @endforeach
            </select>

            <select name="ip_group" class="form-select" style="min-width: 160px; flex: 1;">
                <option value="">All IP Groups</option>
                @foreach($ipGroups as $group)
                    <option value="{{ $group }}" {{ request('ip_group') == $group ? 'selected' : '' }}>
                        {{ $group }}
                    </option>
                @endforeach
            </select>

            <!-- Month Filter -->
            <select name="month" class="form-select" style="min-width: 140px; flex: 1;">
                <option value="">All Months</option>
                @foreach(range(1, 12) as $month)
                    <option value="{{ $month }}" {{ request('month') == $month ? 'selected' : '' }}>
                        {{ DateTime::createFromFormat('!m', $month)->format('F') }}
                    </option>
                @endforeach
            </select>

            <!-- Year Filter -->
            <select name="year" class="form-select" style="min-width: 120px; flex: 1;">
                <option value="">All Years</option>
                @foreach($years as $year)
                    <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                        {{ $year }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter me-1"></i> Filter
            </button>

            <button type="button" id="resetFilters" class="btn btn-outline-secondary">
                <i class="fas fa-redo me-1"></i> Reset
            </button>

            <button type="submit" formaction="{{ route('ip_records.download') }}" class="btn btn-success">
                <i class="fas fa-download me-1"></i> Download
            </button>
        </form>

        <!-- Right: Add New -->
        <a href="{{ route('ip_records.create') }}" class="btn btn-primary add-btn">
            <i class="fas fa-plus me-1"></i> Add New
        </a>
    </div>

    <!-- Loading Spinner -->
    <div id="loadingSpinner" class="text-center" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2">Searching records...</p>
    </div>

    <!-- Table Container -->
    <div id="tableContainer">
        @include('admin.ip_records.partials.table')
    </div>
</div>

<style>
.search-suggestions {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    border: 1px solid #ddd;
    border-top: none;
    border-radius: 0 0 4px 4px;
    max-height: 200px;
    overflow-y: auto;
    z-index: 1000;
    display: none;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.search-suggestion-item {
    padding: 8px 12px;
    cursor: pointer;
    border-bottom: 1px solid #f0f0f0;
    font-size: 14px;
}

.search-suggestion-item:hover {
    background-color: #f8f9fa;
}

.search-suggestion-item:last-child {
    border-bottom: none;
}

.search-clear-btn {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #999;
    cursor: pointer;
    font-size: 14px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.search-clear-btn:hover {
    background: #f0f0f0;
    color: #666;
}

.suggestion-name {
    font-weight: 500;
    color: #333;
}

.suggestion-details {
    font-size: 12px;
    color: #666;
    margin-top: 2px;
}

/* IP Table Styling */
.ip-table thead th {
    background-color: #3E7B27;
    color: #fff;
    font-weight: 600;
    padding: 10px;
    border: none;
}

.ip-table tbody{
   border: 0.5px solid #e5e5e5;
}

</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const suggestionsContainer = document.getElementById('searchSuggestions');
    const clearButton = document.getElementById('clearSearch');
    const filterForm = document.getElementById('filterForm');
    const tableContainer = document.getElementById('tableContainer');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const resetButton = document.getElementById('resetFilters');
    
    let searchTimeout;
    let currentSearchTerm = '';

    // Show/hide clear button based on input content
    function toggleClearButton() {
        if (searchInput.value.trim().length > 0) {
            clearButton.style.display = 'flex';
        } else {
            clearButton.style.display = 'none';
        }
    }

    // Initialize clear button visibility
    toggleClearButton();
    
    // AJAX Search function
    function performSearch() {
        const formData = new FormData(filterForm);
        
        // Show loading spinner
        loadingSpinner.style.display = 'block';
        tableContainer.style.opacity = '0.5';
        
        fetch('{{ route("ip_records.index") }}', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new URLSearchParams(formData)
        })
        .then(response => response.text())
        .then(html => {
            tableContainer.innerHTML = html;
            loadingSpinner.style.display = 'none';
            tableContainer.style.opacity = '1';
        })
        .catch(error => {
            console.error('Error:', error);
            loadingSpinner.style.display = 'none';
            tableContainer.style.opacity = '1';
        });
    }

    // Real-time search with debouncing
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        currentSearchTerm = query;
        
        // Update clear button visibility
        toggleClearButton();
        
        // Clear previous timeout
        clearTimeout(searchTimeout);
        
        // Set new timeout for search (500ms delay)
        searchTimeout = setTimeout(() => {
            if (query.length >= 2 || query.length === 0) {
                performSearch();
            }
        }, 500);
        
        // Show/hide suggestions for short queries
        if (query.length < 2) {
            hideSuggestions();
        }
    });

    // Clear button click handler
    clearButton.addEventListener('click', function() {
        searchInput.value = '';
        currentSearchTerm = '';
        hideSuggestions();
        toggleClearButton();
        performSearch(); // Refresh results
    });

    // Enter key handler
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            hideSuggestions();
            performSearch();
        }
        if (e.key === 'Escape') {
            hideSuggestions();
        }
    });

    // Reset filters
    resetButton.addEventListener('click', function() {
        // Clear all form inputs
        filterForm.reset();
        currentSearchTerm = '';
        toggleClearButton();
        performSearch();
    });

    // Filter changes (municipality, ip_group, month, year)
    document.querySelectorAll('select[name="municipality"], select[name="ip_group"], select[name="month"], select[name="year"]').forEach(select => {
        select.addEventListener('change', function() {
            performSearch();
        });
    });

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-container')) {
            hideSuggestions();
        }
    });

    function hideSuggestions() {
        suggestionsContainer.style.display = 'none';
        suggestionsContainer.innerHTML = '';
    }

    // Handle pagination clicks (for AJAX pagination)
    document.addEventListener('click', function(e) {
        if (e.target.closest('.pagination a')) {
            e.preventDefault();
            const url = e.target.closest('a').href;
            
            loadingSpinner.style.display = 'block';
            tableContainer.style.opacity = '0.5';
            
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
            })
            .catch(error => {
                console.error('Error:', error);
                loadingSpinner.style.display = 'none';
                tableContainer.style.opacity = '1';
            });
        }
    });
});
</script>
@endsection
