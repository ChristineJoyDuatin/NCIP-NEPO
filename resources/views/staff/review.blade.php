@extends('layouts.staff')

@section('title', 'Review Applications')

@section('content')
<div class="container mt-3">

    <!-- Search -->
    <div class="mb-3">
        <input type="text" class="form-control" placeholder="Search applications...">
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#pending">Pending Review</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#approved">Approved</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#returned">Returned</a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Pending -->
        <div id="pending" class="tab-pane fade show active">
            <div class="card shadow-sm p-3">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Endorsement</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Juan Dela Cruz</td>
                            <td>Sept 09, 2025</td>
                            <td><span class="badge bg-warning">Pending</span></td>
                            <td>-</td>
                            <td><a href="#" class="btn btn-sm btn-dark">View</a></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Approved -->
        <div id="approved" class="tab-pane fade">
            <div class="card shadow-sm p-3">
                <p class="text-muted">No approved applications yet.</p>
            </div>
        </div>

        <!-- Returned -->
        <div id="returned" class="tab-pane fade">
            <div class="card shadow-sm p-3">
                <p class="text-muted">No returned applications yet.</p>
            </div>
        </div>
    </div>
</div>
@endsection
