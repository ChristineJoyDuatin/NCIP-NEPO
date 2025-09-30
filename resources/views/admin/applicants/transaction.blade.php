@extends('layouts.admin')

@section('title', 'Applicant COC History')

@section('content')
<div class="container py-4">
    <h3>{{ $applicant->full_name }} - CoC Application History</h3>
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
            @foreach($applications as $index => $app)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $app->submitted_at?->format('M d, Y H:i') ?? 'N/A' }}</td>
                <td>
                    <span class="badge {{ $app->coc_status === 'approved' ? 'bg-success' : 'bg-warning' }}">
                        {{ ucfirst($app->coc_status) ?? 'Pending' }}
                    </span>
                </td>
                <td>
                    @if($app->coc_status === 'approved')
                        <a href="{{ route('admin.applicants.coc.view', $app->id) }}" 
                           class="btn btn-primary btn-sm">
                           View
                        </a>
                    @else
                        <span class="text-muted">Not available</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
