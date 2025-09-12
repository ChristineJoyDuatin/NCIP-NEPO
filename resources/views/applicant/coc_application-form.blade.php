@extends('layouts.applicant')

@section('title', 'COC Form')
@section('page-title', 'NCIP COC Form 1')

@section('content')
<div class="container py-4">
    <div class="container-card">

        <h2 class="fw-bold mb-3">NCIP COC Form 1</h2>

        <form action="{{ route('applicant.coc.submit') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <h4 class="mb-2">Region Info</h4>
            <div class="mb-3">
                <label class="form-label">Province:</label>
                <input type="text" name="province" value="Nueva Ecija" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">AD/Municipality:</label>
                <input type="text" name="municipality" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">AD/Barangay:</label>
                <input type="text" name="barangay" class="form-control" required>
            </div>

            <h4 class="mb-2">Purpose (Check only one)</h4>
            @php
                $purposes = [
                    'Scholarship (SCH)',
                    'Local Employment (LE)',
                    'Land Matter (LM)',
                    'Civil Service Commission (CSC)',
                    'IPMR (IPMR)',
                    'Cert. of Tribal Marriage (CTM)',
                    'Travel Abroad (TA)',
                    'NAPOLCOM Requirement (PNP)',
                    'BJMP: Age Waiver (AW)',
                    'BuCor: Age Waiver (AW)',
                    'BFP: Age Waiver (AW)',
                    'AFP: Age Waiver (AW)'
                ];
            @endphp

            @foreach ($purposes as $key => $purpose)
                <div class="mb-2">
                    <input type="radio" name="purpose" value="{{ $purpose }}" id="purpose{{ $key }}" required>
                    <label for="purpose{{ $key }}">{{ $purpose }}</label>
                    @if(Str::contains($purpose, 'Waiver'))
                        <label class="ms-2">Height Waiver (HW):</label>
                        <input type="text" name="height_waiver[{{ $key }}]" class="form-control d-inline-block w-auto">
                    @endif
                </div>
            @endforeach

            <div class="mb-3">
                <label class="form-label">Others:</label>
                <input type="text" name="purpose_others" class="form-control">
            </div>

            <h4 class="mb-2">Personal Information</h4>
            <div class="mb-3">
                <label class="form-label">First Name:</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Last Name:</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Sex:</label>
                <input type="text" name="sex" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Civil Status:</label>
                <input type="text" name="civil_status" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Place of Origin:</label>
                <input type="text" name="place_origin" class="form-control" required>
            </div>

            <h4 class="mb-2">Present Address</h4>
            <div class="mb-3">
                <label class="form-label">Province:</label>
                <input type="text" name="address_province" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Municipality:</label>
                <input type="text" name="address_municipality" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Barangay:</label>
                <input type="text" name="address_barangay" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Date of Birth:</label>
                <input type="date" name="dob" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">IP Group:</label>
                <input type="text" name="ip_group" class="form-control" required>
            </div>

            <h4 class="mb-2">Spouse Info</h4>
            <div class="mb-3">
                <label class="form-label">Spouse First Name:</label>
                <input type="text" name="spouse_first_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Spouse Last Name:</label>
                <input type="text" name="spouse_last_name" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success w-100 mt-3">
                <i class="fas fa-paper-plane me-2"></i> Submit
            </button>
        </form>

    </div>
</div>
@endsection
