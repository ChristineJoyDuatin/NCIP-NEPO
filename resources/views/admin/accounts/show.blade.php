@extends('layouts.admin')

@section('title', 'Account Details')

@section('content')
<div class="main">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Account Details</h4>
                <p class="text-muted small mb-0">View employee account information</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back
                </a>
                <a href="{{ route('admin.accounts.edit', $account->id) }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>

        <!-- Main Card -->
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="row">
                    <!-- Profile Section -->
                    <div class="col-md-3 text-center border-end">
                        @if($account->profile_picture)
                            <img src="{{ asset('storage/' . $account->profile_picture) }}" 
                                 alt="Profile" 
                                 class="rounded-circle mb-3 border" 
                                 style="width: 100px; height: 100px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3 border"
                                 style="width: 100px; height: 100px;">
                                <i class="fas fa-user text-secondary" style="font-size: 2.5rem;"></i>
                            </div>
                        @endif

                        <h5 class="mb-2">{{ $account->name }}</h5>
                        
                        <div class="mb-2">
                            <span class="badge {{ $account->role == 'admin' ? 'bg-primary' : 'bg-secondary' }}">
                                {{ ucfirst($account->role) }}
                            </span>
                        </div>
                        
                        <span class="badge {{ $account->status == 'active' ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($account->status) }}
                        </span>
                    </div>

                    <!-- Details Section -->
                    <div class="col-md-9 ps-4">
                        <!-- Personal Information -->
                        <div class="mb-4">
                            <h6 class="text-muted mb-3 pb-2 border-bottom">Personal Information</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <small class="text-muted d-block mb-1">First Name</small>
                                    <p class="mb-0">{{ $account->first_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block mb-1">Last Name</small>
                                    <p class="mb-0">{{ $account->last_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block mb-1">Email Address</small>
                                    <p class="mb-0">{{ $account->email }}</p>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block mb-1">Phone Number</small>
                                    <p class="mb-0">{{ $account->contact ?? 'Not provided' }}</p>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted d-block mb-1">Address</small>
                                    <p class="mb-0">{{ $account->address ?? 'Not provided' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Account Information -->
                        <div class="mb-4">
                            <h6 class="text-muted mb-3 pb-2 border-bottom">Account Information</h6>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <small class="text-muted d-block mb-1">Account ID</small>
                                    <p class="mb-0">#{{ $account->id }}</p>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block mb-1">Member Since</small>
                                    <p class="mb-0">{{ $account->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block mb-1">Last Updated</small>
                                    <p class="mb-0">{{ $account->updated_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="pt-3 border-top">
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.accounts.edit', $account->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit"></i> Edit Account
                                </a>
                                <form action="{{ route('admin.accounts.destroy', $account->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Are you sure you want to archive this account?')">
                                        <i class="fas fa-archive"></i> Archive Account
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
