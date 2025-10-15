@extends('layouts.staff')

@section('title', 'Review Applications')

@section('content')
<div class="container mt-3">

    <!-- Search Bar with Test Button -->
    <div class="mb-3">
        <div class="input-group">
            <input type="text" class="form-control" id="searchInput" placeholder="Search by name or date..." autocomplete="off">
            <button class="btn btn-outline-secondary" type="button" id="clearBtn">Clear</button>
        </div>
        <small class="text-muted" id="searchStatus"></small>
    </div>
    
    <div class="card shadow-sm mb-4">
        <div class="card-body p-3">
            <ul class="nav nav-tabs mb-3" id="applicationTabs">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#underReview" data-tab="underReview">
                        Under Review <span class="badge bg-warning" id="underReviewCount">{{ $underReview->count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#approved" data-tab="approved">
                        Approved <span class="badge bg-success" id="approvedCount">{{ $approved->count() }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#returned" data-tab="returned">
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
                            <tbody id="underReviewBody">
                                @forelse($underReview as $app)
                                    <tr class="app-row">
                                        <td class="app-name">{{ $app->applicant->full_name ?? 'N/A' }}</td>
                                        <td class="app-date">{{ $app->created_at->format('M d, Y') }}</td>
                                        <td><span class="badge bg-warning">Under Review</span></td>
                                        <td>{{ $app->remarks ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('staff.review.show', $app->id) }}" class="btn btn-sm btn-dark">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="no-data">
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
                            <tbody id="approvedBody">
                                @forelse($approved as $app)
                                    <tr class="app-row">
                                        <td class="app-name">{{ $app->applicant->full_name ?? 'N/A' }}</td>
                                        <td class="app-date">{{ $app->created_at->format('M d, Y') }}</td>
                                        <td><span class="badge bg-success">Approved</span></td>
                                        <td>{{ $app->remarks ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('staff.review.show', $app->id) }}" class="btn btn-sm btn-dark">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="no-data">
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
                            <tbody id="returnedBody">
                                @forelse($returned as $app)
                                    <tr class="app-row">
                                        <td class="app-name">{{ $app->applicant->full_name ?? 'N/A' }}</td>
                                        <td class="app-date">{{ $app->created_at->format('M d, Y') }}</td>
                                        <td><span class="badge bg-danger">Returned</span></td>
                                        <td>{{ $app->remarks ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('staff.review.show', $app->id) }}" class="btn btn-sm btn-dark">View</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr class="no-data">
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
(function() {
    'use strict';
    
    console.log('🔍 Search script loading...');
    
    // Wait for DOM to be ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSearch);
    } else {
        initSearch();
    }
    
    function initSearch() {
        console.log('✅ DOM ready, initializing search...');
        
        const searchInput = document.getElementById('searchInput');
        const clearBtn = document.getElementById('clearBtn');
        const searchStatus = document.getElementById('searchStatus');
        
        if (!searchInput) {
            console.error('❌ Search input not found!');
            return;
        }
        
        console.log('✅ Search input found');
        
        // Store original badge counts
        storeOriginalCounts();
        
        // Add event listeners
        searchInput.addEventListener('input', handleSearch);
        searchInput.addEventListener('keyup', handleKeyup);
        clearBtn.addEventListener('click', clearSearch);
        
        // Tab switch listener
        document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function() {
                const currentSearch = searchInput.value.trim();
                if (currentSearch) {
                    setTimeout(() => performSearch(currentSearch), 50);
                }
            });
        });
        
        console.log('✅ Search initialized successfully!');
    }
    
    function storeOriginalCounts() {
        document.querySelectorAll('.nav-link .badge').forEach(badge => {
            const count = badge.textContent.trim();
            badge.setAttribute('data-original', count);
            console.log('Stored original count:', count, 'for badge:', badge.id);
        });
    }
    
    function handleSearch(e) {
        const searchTerm = e.target.value;
        console.log('🔎 Input event - Search term:', searchTerm);
        performSearch(searchTerm);
    }
    
    function handleKeyup(e) {
        if (e.key === 'Escape') {
            console.log('⎋ ESC pressed, clearing search');
            clearSearch();
        }
    }
    
    function clearSearch() {
        const searchInput = document.getElementById('searchInput');
        searchInput.value = '';
        performSearch('');
        searchInput.focus();
    }
    
    function performSearch(searchTerm) {
        const search = searchTerm.toLowerCase().trim();
        const searchStatus = document.getElementById('searchStatus');
        
        console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        console.log('🔍 PERFORMING SEARCH');
        console.log('Search term:', search);
        console.log('Search length:', search.length);
        
        // Get active tab
        const activeTabPane = document.querySelector('.tab-pane.active');
        if (!activeTabPane) {
            console.error('❌ No active tab found!');
            return;
        }
        
        const activeTabId = activeTabPane.id;
        console.log('📍 Active tab:', activeTabId);
        
        // Get all rows in active tab
        const rows = activeTabPane.querySelectorAll('.app-row');
        console.log('📊 Total rows found:', rows.length);
        
        if (rows.length === 0) {
            console.log('⚠️ No application rows in this tab');
            searchStatus.textContent = 'No applications to search';
            return;
        }
        
        let visibleCount = 0;
        let hiddenCount = 0;
        
        // Search through rows
        rows.forEach((row, index) => {
            const nameCell = row.querySelector('.app-name');
            const dateCell = row.querySelector('.app-date');
            
            if (!nameCell || !dateCell) {
                console.warn('⚠️ Row missing name or date cell:', index);
                return;
            }
            
            const name = nameCell.textContent.toLowerCase();
            const date = dateCell.textContent.toLowerCase();
            
            // Check if matches
            const matchesName = name.includes(search);
            const matchesDate = date.includes(search);
            const matches = search === '' || matchesName || matchesDate;
            
            // Show or hide
            if (matches) {
                row.style.display = '';
                visibleCount++;
                if (index < 3) { // Only log first 3 for brevity
                    console.log('✅ Showing:', name, '|', date);
                }
            } else {
                row.style.display = 'none';
                hiddenCount++;
                if (index < 3) {
                    console.log('❌ Hiding:', name, '|', date);
                }
            }
        });
        
        console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        console.log('📊 RESULTS:');
        console.log('Visible:', visibleCount);
        console.log('Hidden:', hiddenCount);
        console.log('━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        // Update badge count
        updateBadgeCount(activeTabId, visibleCount, search === '');
        
        // Update status message
        if (search === '') {
            searchStatus.textContent = '';
        } else if (visibleCount === 0) {
            searchStatus.textContent = `No results found for "${searchTerm}"`;
        } else if (visibleCount === 1) {
            searchStatus.textContent = `Found 1 result for "${searchTerm}"`;
        } else {
            searchStatus.textContent = `Found ${visibleCount} results for "${searchTerm}"`;
        }
        
        // Handle empty state
        handleEmptyState(activeTabPane, visibleCount, searchTerm);
    }
    
    function updateBadgeCount(tabId, count, isCleared) {
        const badgeId = tabId + 'Count';
        const badge = document.getElementById(badgeId);
        
        if (badge) {
            if (isCleared) {
                const original = badge.getAttribute('data-original');
                badge.textContent = original || count;
                console.log('🔄 Restored badge to:', original || count);
            } else {
                badge.textContent = count;
                console.log('🔄 Updated badge to:', count);
            }
        }
    }
    
    function handleEmptyState(tabPane, visibleCount, searchTerm) {
        // Remove existing no-results row
        const existingNoResults = tabPane.querySelector('.no-results');
        if (existingNoResults) {
            existingNoResults.remove();
        }
        
        // Hide original no-data row
        const noDataRow = tabPane.querySelector('.no-data');
        if (noDataRow) {
            noDataRow.style.display = 'none';
        }
        
        // Show no-results if needed
        if (visibleCount === 0 && searchTerm) {
            const tbody = tabPane.querySelector('tbody');
            const noResultsRow = document.createElement('tr');
            noResultsRow.className = 'no-results';
            noResultsRow.innerHTML = `
                <td colspan="5" class="text-center text-muted py-4">
                    <i class="bi bi-search"></i>
                    <p class="mb-0">No applications found for "${searchTerm}"</p>
                    <small>Try searching with a different term</small>
                </td>
            `;
            tbody.appendChild(noResultsRow);
        }
    }
    
})();
</script>
@endsection
