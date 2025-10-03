@extends('layouts.admin')

@section('title', 'Account Details - ' . $account->name)

@section('content')
<div class="main">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Account Details</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.accounts.index') }}">Accounts</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $account->name }}</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
            <a href="{{ route('admin.accounts.edit', $account->id) }}" class="btn btn-primary">
                <i class="fas fa-edit me-2"></i>Edit Account
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Left Column - Profile Card -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-body text-center p-4">
                    <!-- Profile Picture -->
                    <div class="position-relative d-inline-block">
                        @if($account->profile_picture)
                            <img src="{{ asset('storage/' . $account->profile_picture) }}" 
                                 alt="Profile Picture" 
                                 class="rounded-circle shadow" 
                                 style="width: 150px; height: 150px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mx-auto"
                                 style="width: 150px; height: 150px;">
                                <i class="fas fa-user text-muted" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        <!-- Status Badge -->
                        <span class="position-absolute bottom-0 end-0 badge rounded-pill 
                                    {{ $account->status == 'active' ? 'bg-success' : 'bg-danger' }} p-2">
                            <i class="fas fa-circle me-1 small"></i>
                            {{ ucfirst($account->status) }}
                        </span>
                    </div>

                    <!-- Name and Role -->
                    <h3 class="mt-4 fw-bold">{{ $account->name }}</h3>
                    <span class="badge bg-primary fs-6 px-3 py-2">
                        <i class="fas fa-user-tag me-2"></i>
                        {{ ucfirst($account->role) }}
                    </span>

                    <!-- Contact Info -->
                    <div class="mt-4 text-start">
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-envelope text-primary me-3" style="width: 20px;"></i>
                            <div>
                                <small class="text-muted d-block">Email</small>
                                <span>{{ $account->email }}</span>
                            </div>
                        </div>
                        
                        @if($account->contact)
                        <div class="d-flex align-items-center mb-3">
                            <i class="fas fa-phone text-primary me-3" style="width: 20px;"></i>
                            <div>
                                <small class="text-muted d-block">Contact</small>
                                <span>{{ $account->contact }}</span>
                            </div>
                        </div>
                        @endif

                        @if($account->address)
                        <div class="d-flex align-items-start">
                            <i class="fas fa-map-marker-alt text-primary me-3 mt-1" style="width: 20px;"></i>
                            <div>
                                <small class="text-muted d-block">Address</small>
                                <span>{{ $account->address }}</span>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Details and Activity -->
        <div class="col-lg-8">
            <!-- Account Information Card -->
            <div class="card shadow border-0 mb-4">
                <div class="card-header bg-transparent border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        Account Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                <div class="bg-primary rounded-circle p-3 me-3">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Full Name</small>
                                    <strong>{{ $account->first_name }} {{ $account->last_name }}</strong>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                <div class="bg-success rounded-circle p-3 me-3">
                                    <i class="fas fa-calendar text-white"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Member Since</small>
                                    <strong>{{ $account->created_at->format('F d, Y') }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                <div class="bg-info rounded-circle p-3 me-3">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Last Updated</small>
                                    <strong>{{ $account->updated_at->format('F d, Y') }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                <div class="bg-warning rounded-circle p-3 me-3">
                                    <i class="fas fa-id-card text-white"></i>
                                </div>
                                <div>
                                    <small class="text-muted d-block">Account ID</small>
                                    <strong>#{{ str_pad($account->id, 6, '0', STR_PAD_LEFT) }}</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="card shadow border-0">
                <div class="card-header bg-transparent border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('admin.accounts.edit', $account->id) }}" 
                               class="btn btn-outline-primary w-100 d-flex align-items-center justify-content-center p-3">
                                <i class="fas fa-edit me-2"></i>
                                Edit Profile
                            </a>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-outline-info w-100 d-flex align-items-center justify-content-center p-3">
                                <i class="fas fa-envelope me-2"></i>
                                Send Message
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button class="btn btn-outline-warning w-100 d-flex align-items-center justify-content-center p-3">
                                <i class="fas fa-key me-2"></i>
                                Reset Password
                            </button>
                        </div>
                        <div class="col-md-6">
                            <form action="{{ route('admin.accounts.destroy', $account->id) }}" method="POST" 
                                  onsubmit="return confirm('Are you sure you want to archive this account?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center p-3">
                                    <i class="fas fa-archive me-2"></i>
                                    Archive Account
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Row -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow border-0">
                <div class="card-body text-center p-4">
                    <i class="fas fa-tasks fa-2x mb-3"></i>
                    <h3 class="fw-bold mb-1">12</h3>
                    <small class="opacity-75">Total Tasks</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow border-0">
                <div class="card-body text-center p-4">
                    <i class="fas fa-check-circle fa-2x mb-3"></i>
                    <h3 class="fw-bold mb-1">8</h3>
                    <small class="opacity-75">Completed</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white shadow border-0">
                <div class="card-body text-center p-4">
                    <i class="fas fa-clock fa-2x mb-3"></i>
                    <h3 class="fw-bold mb-1">3</h3>
                    <small class="opacity-75">Pending</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white shadow border-0">
                <div class="card-body text-center p-4">
                    <i class="fas fa-chart-line fa-2x mb-3"></i>
                    <h3 class="fw-bold mb-1">95%</h3>
                    <small class="opacity-75">Performance</small>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 12px;
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.bg-light {
    background-color: #f8f9fa !important;
}

.badge {
    font-size: 0.75em;
}

.btn {
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.rounded-circle {
    border: 4px solid #fff;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
</style>
@endsection
