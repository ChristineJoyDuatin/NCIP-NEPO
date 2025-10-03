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
        <form method="GET" action="{{ route('ip_records.index') }}" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
            <div class="search-container" style="position: relative; min-width: 180px; flex: 1;">
                <input type="text" name="search" id="searchInput" placeholder="Search by name" value="{{ request('search') }}" class="form-control" autocomplete="off">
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

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter me-1"></i> Filter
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

    <!-- Table -->
    <table class="table table-striped ip-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Present Address</th>
                <th>IP Group</th>
                <th>Date of Census</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->first_name }} {{ $record->last_name }}</td>
                    <td>{{ $record->barangay }}, {{ $record->municipality }}, {{ $record->province }}</td>
                    <td>{{ $record->ip_group }}</td>
                    <td>{{ $record->census_date ? \Carbon\Carbon::parse($record->census_date)->format('m/d/Y') : 'N/A' }}</td>
                    <td class="text-center">
                        <!-- Dropdown -->
                        <div class="dropdown">
                            <button class="btn btn-action-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                ⋮
                            </button>
                           <ul class="dropdown-menu dropdown-menu-end">
                                <li><a href="{{ route('ip_records.show', $record->id) }}" class="dropdown-item">View</a></li>
                                <li>
                                <button class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#archiveModal{{ $record->id }}">
                                    Archive
                                </button>
                            </li>
                        </ul>
                        </div>

                        <!-- Archive Modal -->
                        <div class="modal fade" id="archiveModal{{ $record->id }}" tabindex="-1" aria-labelledby="archiveModalLabel{{ $record->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content shadow">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="archiveModalLabel{{ $record->id }}">
                                            <i class="fas fa-exclamation-triangle me-1"></i> Confirm Archive
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to move <strong>{{ $record->first_name }} {{ $record->last_name }}</strong> to the archive?
                                        <br>
                                        <small class="text-muted">This action won't delete the record permanently. It can be restored later.</small>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                        <form action="{{ route('ip_records.destroy', $record->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Yes, Archive</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

        <div class="pagination mt-3">
            {{ $records->appends(request()->query())->links('pagination::bootstrap-4') }}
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
    
    // Get all records data from PHP
    const allRecords = [
        @foreach($records as $record)
        {
            'full_name': '{{ $record->first_name }} {{ $record->last_name }}',
            'address': '{{ $record->barangay }}, {{ $record->municipality }}, {{ $record->province }}',
            'ip_group': '{{ $record->ip_group }}'
        },
        @endforeach
    ];

    searchInput.addEventListener('input', function() {
        const query = this.value.trim().toLowerCase();
        
        // Update clear button visibility
        toggleClearButton();
        
        if (query.length < 1) {
            hideSuggestions();
            return;
        }

        // Filter records instantly - improved matching
        const filteredRecords = allRecords.filter(record => {
            const fullName = record.full_name.toLowerCase();
            const queryLower = query.toLowerCase();
            
            // Split query into words for better matching
            const queryWords = queryLower.split(' ').filter(word => word.length > 0);
            
            // Check if all query words are found in the full name
            const nameMatches = queryWords.every(word => fullName.includes(word));
            
            // Also check if query matches start of first name or last name
            const nameWords = fullName.split(' ');
            const startsWithMatch = nameWords.some(nameWord => nameWord.startsWith(queryLower));
            
            // Check address and IP group matches
            const addressMatches = record.address.toLowerCase().includes(queryLower);
            const ipGroupMatches = record.ip_group.toLowerCase().includes(queryLower);
            
            return nameMatches || startsWithMatch || addressMatches || ipGroupMatches;
        }).slice(0, 10); // Limit to 10 results

        displaySuggestions(filteredRecords);
    });

    // Clear button click handler
    clearButton.addEventListener('click', function() {
        searchInput.value = '';
        hideSuggestions();
        toggleClearButton();
        
        // Submit form to show all records
        searchInput.closest('form').submit();
    });

    // Add keyboard support
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            hideSuggestions();
            // Submit the form when Enter is pressed
            this.closest('form').submit();
        }
        if (e.key === 'Escape') {
            hideSuggestions();
        }
    });

    searchInput.addEventListener('focus', function() {
        const query = this.value.trim().toLowerCase();
        if (query.length >= 1) {
            const queryLower = query.toLowerCase();
            const filteredRecords = allRecords.filter(record => {
                const fullName = record.full_name.toLowerCase();
                
                // Split query into words for better matching
                const queryWords = queryLower.split(' ').filter(word => word.length > 0);
                
                // Check if all query words are found in the full name
                const nameMatches = queryWords.every(word => fullName.includes(word));
                
                // Also check if query matches start of first name or last name
                const nameWords = fullName.split(' ');
                const startsWithMatch = nameWords.some(nameWord => nameWord.startsWith(queryLower));
                
                // Check address and IP group matches
                const addressMatches = record.address.toLowerCase().includes(queryLower);
                const ipGroupMatches = record.ip_group.toLowerCase().includes(queryLower);
                
                return nameMatches || startsWithMatch || addressMatches || ipGroupMatches;
            }).slice(0, 10);
            displaySuggestions(filteredRecords);
        }
    });

    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-container')) {
            hideSuggestions();
        }
    });

    function displaySuggestions(suggestions) {
        if (suggestions.length === 0) {
            hideSuggestions();
            return;
        }

        let html = '';
        suggestions.forEach(item => {
            html += `
                <div class="search-suggestion-item" data-name="${item.full_name}">
                    <div class="suggestion-name">${item.full_name}</div>
                    <div class="suggestion-details">${item.address} • ${item.ip_group}</div>
                </div>
            `;
        });

        suggestionsContainer.innerHTML = html;
        suggestionsContainer.style.display = 'block';

        // Add click handlers to suggestion items
        suggestionsContainer.querySelectorAll('.search-suggestion-item').forEach(item => {
            item.addEventListener('click', function() {
                const name = this.getAttribute('data-name');
                searchInput.value = name;
                hideSuggestions();
                
                // Don't submit form automatically - let user manually search or filter
                // Just populate the search field
                searchInput.focus();
            });
        });
    }

    function hideSuggestions() {
        suggestionsContainer.style.display = 'none';
        suggestionsContainer.innerHTML = '';
    }
});
</script>
@endsection
