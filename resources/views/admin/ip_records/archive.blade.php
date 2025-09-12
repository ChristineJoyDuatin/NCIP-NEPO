@extends('layouts.admin')

@section('title', 'Archived Records')

@section('content')
<div class="main">

    <!-- Topbar -->
    <div class="topbar mb-3">
        <h2>Archived Records</h2>
    </div>

    <!-- Flash Success -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Nav Tabs -->
    <ul class="nav nav-tabs mb-3" id="archiveTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="ip-tab" data-bs-toggle="tab" data-bs-target="#ip-records" type="button" role="tab">
                IP Records
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="accounts-tab" data-bs-toggle="tab" data-bs-target="#accounts" type="button" role="tab">
                Accounts
            </button>
        </li>
    </ul>

    <div class="tab-content" id="archiveTabsContent">
        <!-- Archived IP Records -->
        <div class="tab-pane fade show active" id="ip-records" role="tabpanel">
            <table class="table table-striped ip-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Present Address</th>
                        <th>IP Group</th>
                        <th>Date Archived</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $record)
                        <tr>
                            <td>{{ $record->first_name }} {{ $record->last_name }}</td>
                            <td>{{ $record->barangay }}, {{ $record->municipality }}, {{ $record->province }}</td>
                            <td>{{ $record->ip_group }}</td>
                            <td>{{ \Carbon\Carbon::parse($record->updated_at)->format('m/d/Y') }}</td>
                            <td class="text-center">
                                <form action="{{ route('ip_records.restore', $record->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-undo me-1"></i> Restore
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No archived IP records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination mt-3">
                {{ $records->links() }}
            </div>
        </div>

        <!-- Archived Accounts -->
        <div class="tab-pane fade" id="accounts" role="tabpanel">
            <table class="table table-striped align-middle">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Date Archived</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accounts as $account)
                        <tr>
                            <td>{{ $account->first_name }} {{ $account->last_name }}</td>
                            <td>{{ $account->email }}</td>
                            <td>{{ ucfirst($account->role) }}</td>
                            <td>
                                @if($account->status === 'active')
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>{{ $account->deleted_at->format('m/d/Y') }}</td>
                            <td class="text-center">
                                <form action="{{ route('admin.accounts.restore', $account->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-undo me-1"></i> Restore
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No archived accounts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination mt-3">
                {{ $accounts->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
