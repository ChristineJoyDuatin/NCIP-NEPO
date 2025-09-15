@extends('layouts.staff')

@section('title', 'Application Details')

@section('content')
<div class="container mt-3">
    <div class="card shadow-sm p-3">
        <h4>Application Details</h4>
        <p><strong>Name:</strong> {{ $application->user->full_name ?? 'N/A' }}</p>
        <p><strong>Status:</strong> {{ $application->status }}</p>
        <p><strong>Remarks:</strong> {{ $application->remarks ?? 'None' }}</p>
        <p><strong>Tribe:</strong> {{ $application->tribe ?? 'N/A' }}</p>

        <a href="{{ route('staff.review') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
</div>
@endsection
