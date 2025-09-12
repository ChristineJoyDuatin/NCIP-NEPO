@extends('layouts.applicant')

@section('title', 'COC Form')
@section('page-title', 'NCIP COC Form 1')

@section('content')
<div class="container py-4">
    <div class="container-card">

        <h2 class="fw-bold mb-3">NCIP COC Form 1</h2>

        <form action="{{ route('applicant.coc.step1.save') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Region Info --}}
            <h4 class="mb-2">Region Info</h4>
            <div class="mb-3">
                <label class="form-label">Province:</label>
                <select name="province" id="province" class="form-control" required>
                    <option disabled selected>Select Province</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Municipality:</label>
                <select name="municipality" id="municipality" class="form-control" required>
                    <option disabled selected>Select Municipality</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Barangay:</label>
                <select name="barangay" id="barangay" class="form-control" required>
                    <option disabled selected>Select Barangay</option>
                </select>
            </div>

            {{-- Purpose --}}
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
                        <input type="text" name="height_waiver[{{ $key }}]" class="form-control d-inline-block w-auto" placeholder="Enter Height Waiver">
                    @endif
                </div>
            @endforeach
            <div class="mb-3">
                <label class="form-label">Others:</label>
                <input type="text" name="purpose_others" class="form-control" placeholder="If purpose is not listed">
            </div>

            {{-- Personal Information --}}
            <h4 class="mb-2">Personal Information</h4>
            <div class="mb-3">
                <label class="form-label">First Name:</label>
                <input type="text" name="first_name" class="form-control" placeholder="Enter First Name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Last Name:</label>
                <input type="text" name="last_name" class="form-control" placeholder="Enter Last Name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Sex:</label>
                <input type="text" name="sex" class="form-control" placeholder="Male/Female" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Civil Status:</label>
                <input type="text" name="civil_status" class="form-control" placeholder="Single/Married" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Place of Origin:</label>
                <input type="text" name="place_origin" class="form-control" placeholder="City/Municipality" required>
            </div>

            {{-- Spouse Info Note --}}
            <small class="form-text text-muted mb-2 d-block">
                If married, provide the name of your spouse. If not married, indicate N/A.
            </small>

            {{-- Spouse Info --}}
            <h4 class="mb-2">Spouse Info</h4>
            <div class="mb-3">
                <label class="form-label">Spouse First Name:</label>
                <input type="text" name="spouse_first_name" class="form-control" placeholder="Enter Spouse First Name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Spouse Last Name:</label>
                <input type="text" name="spouse_last_name" class="form-control" placeholder="Enter Spouse Last Name" required>
            </div>

            <button type="submit" class="btn btn-success w-100 mt-3">
                <i class="fas fa-paper-plane me-2"></i> Next: Step 2
            </button>
        </form>

    </div>
</div>

{{-- JS for dynamic Province → Municipality → Barangay --}}
<script>
document.addEventListener('DOMContentLoaded', async () => {
    const provinceSelect = document.getElementById('province');
    const municipalitySelect = document.getElementById('municipality');
    const barangaySelect = document.getElementById('barangay');

    const provinces = (await (await fetch('/data/provinces.json')).json()).RECORDS;
    const municipalitiesData = (await (await fetch('/data/mun.json')).json()).RECORDS;
    const barangaysData = (await (await fetch('/data/brgy.json')).json()).RECORDS;

    // Populate provinces
    provinceSelect.innerHTML = '<option disabled selected>Select Province</option>';
    provinces.forEach(p => {
        provinceSelect.innerHTML += `<option value="${p.provCode}">${p.provDesc}</option>`;
    });

    // When province changes, populate municipalities
    provinceSelect.addEventListener('change', function() {
        const selectedProvCode = this.value;
        municipalitySelect.innerHTML = '<option disabled selected>Select Municipality</option>';
        barangaySelect.innerHTML = '<option disabled selected>Select Barangay</option>';

        const filteredMunicipalities = municipalitiesData.filter(m => m.provCode === selectedProvCode);
        filteredMunicipalities.forEach(m => {
            municipalitySelect.innerHTML += `<option value="${m.citymunCode}">${m.citymunDesc}</option>`;
        });
    });

    // When municipality changes, populate barangays
    municipalitySelect.addEventListener('change', function() {
        const selectedMunCode = this.value;
        barangaySelect.innerHTML = '<option disabled selected>Select Barangay</option>';

        const filteredBarangays = barangaysData.filter(b => b.citymunCode === selectedMunCode);
        filteredBarangays.forEach(b => {
            barangaySelect.innerHTML += `<option value="${b.brgyCode}">${b.brgyDesc}</option>`;
        });
    });
});
</script>
@endsection
