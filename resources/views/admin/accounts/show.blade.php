@extends('layouts.admin')

@section('title', 'Account Details')

@section('content')
<div class="main">
    <div class="container-fluid">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Account Details</h4>
                <p class="text-muted mb-0">View employee account information</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.accounts.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
                <a href="{{ route('admin.accounts.edit', $account->id) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Profile Section -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <!-- Profile Picture -->
                        @if($account->profile_picture)
                            <img src="{{ asset('storage/' . $account->profile_picture) }}" 
                                 alt="Profile" 
                                 class="rounded-circle mb-3" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3"
                                 style="width: 120px; height: 120px;">
                                <i class="fas fa-user text-muted" style="font-size: 2rem;"></i>
                            </div>
                        @endif

                        <h5 class="fw-bold">{{ $account->name }}</h5>
                        
                        <div class="mb-2">
                            <span class="badge bg-{{ $account->role == 'admin' ? 'primary' : 'secondary' }}">
                                {{ ucfirst($account->role) }}
                            </span>
                        </div>
                        
                        <div>
                            <span class="badge bg-{{ $account->status == 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($account->status) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details Section -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h6 class="card-title mb-0">Personal Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small mb-1">First Name</label>
                                <p class="mb-0 fw-semibold">{{ $account->first_name }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small mb-1">Last Name</label>
                                <p class="mb-0 fw-semibold">{{ $account->last_name }}</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small mb-1">Email Address</label>
                                <p class="mb-0 fw-semibold">{{ $account->email }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small mb-1">Phone Number</label>
                                <p class="mb-0 fw-semibold">{{ $account->contact ?? 'Not provided' }}</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="form-label text-muted small mb-1">Address</label>
                                <p class="mb-0 fw-semibold">{{ $account->address ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Account Information -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">Account Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small mb-1">Account ID</label>
                                <p class="mb-0 fw-semibold">#{{ $account->id }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small mb-1">Member Since</label>
                                <p class="mb-0 fw-semibold">{{ $account->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-muted small mb-1">Last Updated</label>
                                <p class="mb-0 fw-semibold">{{ $account->updated_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="card-title mb-0">Actions</h6>
                    </div>
                    <div class="card-body">
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="{{ route('admin.accounts.edit', $account->id) }}" class="btn btn-primary">
                                <i class="fas fa-edit me-1"></i> Edit Account
                            </a>
                            <form action="{{ route('admin.accounts.destroy', $account->id) }}" method="POST" 
                                  class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to archive this account?')">
                                    <i class="fas fa-archive me-1"></i> Archive Account
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
