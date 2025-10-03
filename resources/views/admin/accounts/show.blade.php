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

        <!-- Main Content -->
        <div class="row">
            <!-- Profile Card -->
            <div class="col-lg-4 col-md-5 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        @if($account->profile_picture)
                            <img src="{{ asset('storage/' . $account->profile_picture) }}" 
                                 alt="Profile" 
                                 class="rounded-circle mb-3" 
                                 style="width: 130px; height: 130px; object-fit: cover; border: 4px solid #f8f9fa;">
                        @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto mb-3"
                                 style="width: 130px; height: 130px; border: 4px solid #f8f9fa;">
                                <i class="fas fa-user text-secondary" style="font-size: 3rem;"></i>
                            </div>
                        @endif

                        <h5 class="mb-2 fw-bold">{{ $account->name }}</h5>
                        
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <span class="badge bg-{{ $account->role == 'admin' ? 'primary' : 'secondary' }} px-3 py-2">
                                {{ ucfirst($account->role) }}
                            </span>
                            <span class="badge bg-{{ $account->status == 'active' ? 'success' : 'danger' }} px-3 py-2">
                                {{ ucfirst($account->status) }}
                            </span>
                        </div>

                        <div class="border-top pt-3 mt-3">
                            <div class="text-start">
                                <small class="text-muted d-block mb-2 text-uppercase" style="font-size: 0.7rem; font-weight: 600; letter-spacing: 0.5px;">Account ID</small>
                                <p class="mb-3">#{{ $account->id }}</p>
                                
                                <small class="text-muted d-block mb-2 text-uppercase" style="font-size: 0.7rem; font-weight: 600; letter-spacing: 0.5px;">Member Since</small>
                                <p class="mb-0">{{ $account->created_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details Card -->
            <div class="col-lg-8 col-md-7">
                <div class="card shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 pb-2 border-bottom">Personal Information</h6>
                        
                        <div class="row mb-3">
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block mb-1 text-uppercase" style="font-size: 0.7rem; font-weight: 600; letter-spacing: 0.5px;">First Name</small>
                                <p class="mb-0">{{ $account->first_name }}</p>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block mb-1 text-uppercase" style="font-size: 0.7rem; font-weight: 600; letter-spacing: 0.5px;">Last Name</small>
                                <p class="mb-0">{{ $account->last_name }}</p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block mb-1 text-uppercase" style="font-size: 0.7rem; font-weight: 600; letter-spacing: 0.5px;">Email Address</small>
                                <p class="mb-0">{{ $account->email }}</p>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <small class="text-muted d-block mb-1 text-uppercase" style="font-size: 0.7rem; font-weight: 600; letter-spacing: 0.5px;">Phone Number</small>
                                <p class="mb-0">{{ $account->contact ?? 'Not provided' }}</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <small class="text-muted d-block mb-1 text-uppercase" style="font-size: 0.7rem; font-weight: 600; letter-spacing: 0.5px;">Address</small>
                                <p class="mb-0">{{ $account->address ?? 'Not provided' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h6 class="fw-bold mb-3 pb-2 border-bottom">Account Actions</h6>
                        
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.accounts.edit', $account->id) }}" class="btn btn-primary">
                                <i class="fas fa-edit me-1"></i> Edit Account
                            </a>
                            <form action="{{ route('admin.accounts.destroy', $account->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to archive this account?')">
                                    <i class="fas fa-archive me-1"></i> Archive Account
                                </button>
                            </form>
                        </div>

                        <div class="mt-3 pt-3 border-top">
                            <small class="text-muted d-block mb-1 text-uppercase" style="font-size: 0.7rem; font-weight: 600; letter-spacing: 0.5px;">Last Updated</small>
                            <p class="mb-0">{{ $account->updated_at->format('M d, Y \a\t h:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
