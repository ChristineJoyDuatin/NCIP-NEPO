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
                <div class="row g-0">
                    <!-- Profile Section -->
                    <div class="col-md-4 text-center pe-4 border-end">
                        <div class="py-3">
                            @if($account->profile_picture)
                                <img src="{{ asset('storage/' . $account->profile_picture) }}" 
                                     alt="Profile" 
                                     class="rounded-circle mb-3" 
                                     style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #e9ecef;">
                            @else
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3"
                                     style="width: 120px; height: 120px; border: 3px solid #e9ecef;">
                                    <i class="fas fa-user text-secondary" style="font-size: 2.5rem;"></i>
                                </div>
                            @endif

                            <h5 class="mb-2">{{ $account->name }}</h5>
                            
                            <div class="mb-2">
                                <span class="badge {{ $account->role == 'admin' ? 'bg-primary' : 'bg-secondary' }} px-3 py-2">
                                    {{ ucfirst($account->role) }}
                                </span>
                            </div>
                            
                            <span class="badge {{ $account->status == 'active' ? 'bg-success' : 'bg-danger' }} px-3 py-2">
                                {{ ucfirst($account->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Details Section -->
                    <div class="col-md-8 ps-4">
                        <!-- Personal Information -->
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3 pb-2 border-bottom">Personal Information</h6>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">First Name</small>
                                    <p class="mb-0 fw-medium">{{ $account->first_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Last Name</small>
                                    <p class="mb-0 fw-medium">{{ $account->last_name }}</p>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Email Address</small>
                                    <p class="mb-0 fw-medium">{{ $account->email }}</p>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Phone Number</small>
                                    <p class="mb-0 fw-medium">{{ $account->contact ?? 'Not provided' }}</p>
                                </div>
                                <div class="col-12">
                                    <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Address</small>
                                    <p class="mb-0 fw-medium">{{ $account->address ?? 'Not provided' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Account Information -->
                        <div class="mb-4">
                            <h6 class="fw-semibold mb-3 pb-2 border-bottom">Account Information</h6>
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Account ID</small>
                                    <p class="mb-0 fw-medium">#{{ $account->id }}</p>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Member Since</small>
                                    <p class="mb-0 fw-medium">{{ $account->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted text-uppercase d-block mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Last Updated</small>
                                    <p class="mb-0 fw-medium">{{ $account->updated_at->format('M d, Y') }}</p>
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
