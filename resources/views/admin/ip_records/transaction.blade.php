@extends('layouts.admin')

@section('content')
<div class="main">
    <div class="topbar mb-3">
        <h2>Transactions for {{ $record->first_name }} {{ $record->last_name }}</h2>
    </div>

    <div class="card p-3">
        <p>This is a placeholder for viewing transactions related to the IP Record.</p>
        <!-- Implement your actual transaction logic here -->
        <a href="{{ route('ip_records.index') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
</div>
@endsection
