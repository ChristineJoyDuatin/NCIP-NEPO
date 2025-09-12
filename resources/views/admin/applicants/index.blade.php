@extends('layouts.admin')

@section('title', 'Applicants')

@section('content')
<div class="main">

    <!-- ✅ Flash Success -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 🔍 Search + Buttons Container -->
    <div class="card border-0 shadow p-3 mb-4" style="min-width: 600px;">
        <div class="d-flex align-items-center gap-3 flex-wrap">

            <!-- Search Bar -->
            <form action="{{ route('admin.applicants.index') }}" method="GET" style="width: 280px;">
                <input
                    type="text"
                    name="search"
                    class="form-control form-control-sm rounded-3 ps-5"
                    placeholder="Search by name or email...
                    "
                    value="{{ request('search') }}"
                    style="height: 36px; background: url('data:image/svg+xml;utf8,<svg fill=\'%230d6efd\' xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 24 24\' width=\'16\' height=\'16\'><path d=\'M10 2a8 8 0 015.29 13.71l4.36 4.36-1.42 1.42-4.36-4.36A8 8 0 1110 2zm0 2a6 6 0 100 12 6 6 0 000-12z\'/></svg>') no-repeat 12px center; background-size: 16px 16px;"
                />
            </form>

            <!-- Application Button -->
            <a href="{{ route('admin.applicants.index') }}" 
               class="btn shadow-sm d-flex align-items-center justify-content-center px-4 py-3 text-decoration-none"
               style="width: 140px; border-radius: 12px; background-color:rgb(232, 231, 231); color:rgb(42, 42, 44); font-weight: 600; transition: background-color 0.3s, box-shadow 0.3s;">
                Application
            </a>

            <!-- ✅ Corrected Account Button -->
            <a href="{{ route('admin.applicants.accounts') }}" 
               class="btn shadow-sm d-flex align-items-center justify-content-center px-4 py-3 text-decoration-none"
               style="width: 140px; border-radius: 12px; background-color:rgb(232, 231, 231); color:rgb(42, 42, 44); font-weight: 600; transition: background-color 0.3s, box-shadow 0.3s;">
                Account
            </a>
        </div>
    </div>

    <!-- 📋 Applicants Table -->
    <table class="table table-striped align-middle">
        <thead class="bg-dark text-white">
            <tr>
                <th>Name</th>
                <th>Date of Application</th>
                <th>IP Group</th> 
                <th>Endorsement</th>
                <th>COC Status</th>
                <th class="text-center">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($applicants as $applicant)
                <tr>
                    <td>{{ $applicant->first_name }} {{ $applicant->last_name }}</td>
                    <td>{{ \Carbon\Carbon::parse($applicant->created_at)->format('M d, Y') }}</td>
                    <td>{{ $applicant->ip_group ?? '-' }}</td>
                    <td>{{ $applicant->endorsed_by ?? 'Not yet endorsed' }}</td>
                    <td>
                        @if($applicant->coc_status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @elseif($applicant->coc_status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                        @else
                            <span class="badge bg-secondary">Pending</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light border" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a href="{{ route('admin.applicants.show', $applicant->id) }}" class="dropdown-item">
                                        View
                                    </a>
                                </li>
                                <li>
                                    <form action="{{ route('admin.applicants.approve', $applicant->id) }}" method="POST">
                                        @csrf
                                        <button
                                            type="submit"
                                            class="dropdown-item text-success"
                                            onclick="return confirm('Approve this applicant?')"
                                        >Approve</button>
                                    </form>
                                </li>
                                <li>
                                    <form action="#" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="dropdown-item text-danger"
                                            onclick="return confirm('Delete this applicant?')"
                                        >Delete</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No applicants found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div class="mt-3">
        {{ $applicants->links('pagination::bootstrap-4') }}
    </div>

</div>
@endsection
