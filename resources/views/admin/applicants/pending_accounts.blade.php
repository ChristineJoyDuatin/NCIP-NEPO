@extends('layouts.admin')

@section('title', 'Pending Accounts')

@section('content')
<div class="main">
    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Search & Tabs -->
    <div class="card border-0 shadow p-3 mb-4" style="min-width: 600px;">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <form action="{{ route('admin.applicants.pending') }}" method="GET" style="width: 280px;">
                <input type="text" name="search" class="form-control form-control-sm rounded-3 ps-5"
                    placeholder="Search by name or email..." value="{{ request('search') }}">
            </form>

            <a href="{{ route('admin.applicants.pending') }}" class="btn btn-warning fw-bold">Pending</a>
            <a href="{{ route('admin.applicants.accounts') }}" class="btn btn-secondary fw-bold">Approved</a>
        </div>
    </div>

    <!-- Table -->
    <table class="table table-striped align-middle">
        <thead class="bg-dark text-white">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Status</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pendingAccounts as $account)
                <tr>
                    <td>{{ $account->first_name }} {{ $account->last_name }}</td>
                    <td>{{ $account->email }}</td>
                    <td>{{ $account->contact ?? 'N/A' }}</td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            {{ ucfirst($account->status) }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light" type="button" id="actionDropdown{{ $account->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="actionDropdown{{ $account->id }}">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.applicants.view', $account->id) }}">
                                        View
                                    </a>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('admin.applicants.approve', $account->id) }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-success">Approve</button>
                                    </form>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('admin.applicants.decline', $account->id) }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">Decline</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">No pending accounts.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
