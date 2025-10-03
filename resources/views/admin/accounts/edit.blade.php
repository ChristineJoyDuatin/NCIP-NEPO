@extends('layouts.admin')

@section('title', 'Edit Employee Account')

@section('content')
<div class="main">
    <div class="card shadow border-0 p-4" style="max-width: 900px; margin:auto; border-radius: 12px;">
        <h4 class="mb-1 fw-bold">Edit Employee Account</h4>
        <p class="text-muted mb-4">Update the account information for {{ $account->name }}.</p>

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Current Profile Picture -->
        @if($account->profile_picture)
            <div class="text-center mb-4">
                <img src="{{ asset('storage/' . $account->profile_picture) }}" 
                     alt="Profile Picture" 
                     class="rounded-circle" 
                     style="width: 100px; height: 100px; object-fit: cover;">
                <p class="text-muted mt-2">Current Profile Picture</p>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('admin.accounts.update', $account->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row g-3">
                <!-- First Name -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">First Name</label>
                    <input type="text" name="first_name" 
                           class="form-control rounded-3 @error('first_name') is-invalid @enderror" 
                           placeholder="Enter first name" 
                           value="{{ old('first_name', $account->first_name) }}" required>
                </div>

                <!-- Last Name -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Last Name</label>
                    <input type="text" name="last_name" 
                           class="form-control rounded-3 @error('last_name') is-invalid @enderror" 
                           placeholder="Enter last name" 
                           value="{{ old('last_name', $account->last_name) }}" required>
                </div>

                <!-- Profile Picture -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Profile Picture</label>
                    <input type="file" name="profile_picture" 
                           class="form-control rounded-3 @error('profile_picture') is-invalid @enderror">
                    <small class="text-muted">Leave empty to keep current picture</small>
                </div>

                <!-- Role -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Role</label>
                    <select name="role" class="form-select rounded-3">
                        <option value="staff" {{ $account->role == 'staff' ? 'selected' : '' }}>Staff</option>
                        <option value="admin" {{ $account->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Phone Number</label>
                    <input type="text" name="contact" 
                           class="form-control rounded-3 @error('contact') is-invalid @enderror" 
                           placeholder="Enter phone number" 
                           value="{{ old('contact', $account->contact) }}">
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Email</label>
                    <input type="email" name="email" 
                           class="form-control rounded-3 @error('email') is-invalid @enderror" 
                           placeholder="example@gmail.com" 
                           value="{{ old('email', $account->email) }}" required>
                </div>

                <!-- Address -->
                <div class="col-md-12">
                    <label class="form-label fw-bold">Address</label>
                    <input type="text" name="address" 
                           class="form-control rounded-3 @error('address') is-invalid @enderror" 
                           placeholder="Enter address" 
                           value="{{ old('address', $account->address) }}">
                </div>

                <!-- Status -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Status</label>
                    <select name="status" class="form-select rounded-3">
                        <option value="active" {{ $account->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $account->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <!-- Password Note -->
                <div class="col-md-6">
                    <label class="form-label fw-bold">Password</label>
                    <input type="text" class="form-control" value="********" disabled>
                    <small class="text-muted">Password cannot be changed here. Use password reset feature.</small>
                </div>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end mt-4 gap-2">
                <a href="{{ route('admin.accounts.index') }}" class="btn btn-secondary px-4">Cancel</a>
                <button type="submit" class="btn btn-primary px-4">Update Account</button>
            </div>
        </form>
    </div>
</div>
@endsection
