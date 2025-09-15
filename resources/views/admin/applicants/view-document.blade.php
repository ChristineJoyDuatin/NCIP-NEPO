@extends('layouts.admin')

@section('title', 'View Document')

@section('content')
<div class="container py-4">
    <h3>{{ $applicant->first_name }} {{ $applicant->last_name }} - Document</h3>
    <hr>

    @if(in_array($extension, ['jpg','jpeg','png','gif']))
        <img src="{{ asset('storage/' . $applicant->document_path) }}" 
             alt="Document" class="img-fluid rounded shadow">
    @elseif($extension === 'pdf')
        <iframe src="{{ asset('storage/' . $applicant->document_path) }}" 
                width="100%" height="600px"></iframe>
    @else
        <p>Cannot preview this file. 
           <a href="{{ asset('storage/' . $applicant->document_path) }}" target="_blank">Download</a>
        </p>
    @endif

    <div class="mt-3">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>
@endsection
