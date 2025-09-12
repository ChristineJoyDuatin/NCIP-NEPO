@extends('layouts.applicant')

@section('title', 'Profile')

@section('content')
<div class="profile-card">
    <h2>My Profile</h2>
    <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
    <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
    <p><strong>IP Group:</strong> Dumagat</p>

    <a href="#" class="btn btn-primary">Edit Profile</a>
</div>
@endsection
