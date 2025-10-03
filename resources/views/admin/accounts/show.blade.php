@extends('layouts.admin')

@section('title', 'View Account')

@section('content')
<div class="main p-4">
    <div class="card shadow p-4">
        <h2 class="mb-4">Account Details</h2>
        
        <!-- Profile Picture -->
        @if($account->profile_picture)
            <div class="text-center mb-4">
                <img src="{{ asset('storage/' . $account->profile_picture) }}" 
                     alt="Profile Picture" 
                     class="rounded-circle" 
                     style="width: 150px; height: 150px; object-fit: cover;">
            </div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <p><strong>First Name:</strong> {{ $account->first_name }}</p>
                <p><strong>Last Name:</strong> {{ $account->last_name }}</p>
                <p><strong>Email:</strong> {{ $account->email }}</p>
                <p><strong>Contact:</strong> {{ $account->contact ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <p><strong>Role:</strong> 
                    <span class="badge bg-{{ $account->role == 'admin' ? 'primary' : 'secondary' }}">
                        {{ ucfirst($account->role) }}
                    </span>
                </p>
                <p><strong>Status:</strong> 
                    <span class="badge bg-{{ $account->status == 'active' ? 'success' : 'danger' }}">
                        {{ ucfirst($account->status) }}
                    </span>
                </p>
                <p><strong>Address:</strong> {{ $account->address ?? 'N/A' }}</p>
                <p><strong>Created At:</strong> {{ $account->created_at->format('M d, Y') }}</p>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('admin.accounts.index') }}" class="btn btn-secondary">Back to List</a>
            <a href="{{ route('admin.accounts.edit', $account->id) }}" class="btn btn-primary">Edit Account</a>
        </div>
    </div>
</div>
@endsection
