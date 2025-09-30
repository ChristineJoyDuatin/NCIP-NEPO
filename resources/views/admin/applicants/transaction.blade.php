@extends('layouts.admin')
@section('title', 'Applicant COC History')
@section('content')
<div class="container py-4">
    {{-- ✅ Use first_name and last_name instead of full_name --}}
    <h3>{{ $applicant->first_name }} {{ $applicant->last_name }} - CoC Application History</h3>
    <hr>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Submitted At</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($applications as $index => $app)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $app->submitted_at?->format('M d, Y H:i') ?? 'N/A' }}</td>
                <td>
                    <span class="badge {{ $app->coc_status === 'Approved' ? 'bg-success' : 'bg-warning' }}">
                        {{ $app->coc_status ?? 'Pending' }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.applicants.coc.view', $app->id) }}" 
                       class="btn btn-primary btn-sm">
                       View
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted py-4">
                    No COC applications found for this account.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <a href="{{ route('admin.applicants.accounts') }}" class="btn btn-secondary">
        Back to Accounts
    </a>
</div>
@endsection
