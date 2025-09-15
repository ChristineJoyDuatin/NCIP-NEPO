@extends('layouts.applicant')

@section('title', 'Resubmit Application')

@section('content')
<div class="container mt-4" style="max-width: 700px;">
    <div class="card p-4 shadow-lg rounded-lg bg-yellow-50">
        <h2 class="mb-3">⚠️ Document Resubmission Required</h2>

        <p>
            {{ $application->remarks ?? 'The required document you submitted is either incomplete or contains unclear details. Please re-upload a new and updated version. Make sure all information is complete and that any images or text are clear and accurate.' }}
        </p>

        <form action="{{ route('applicant.coc.resubmit.post', $application->id) }}" method="POST">

            @csrf
            <button type="submit" class="btn btn-warning mt-3">Resubmit</button>
        </form>

        <p class="mt-3">
            <strong>Status:</strong> <span class="badge bg-danger">Returned</span>
        </p>
    </div>
</div>
@endsection
