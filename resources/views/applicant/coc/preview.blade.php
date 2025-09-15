@extends('layouts.applicant')

@section('title', 'COC Form - Preview')
@section('page-title', 'Step 6: Preview & Confirm')

@section('content')
<div class="container py-4 d-flex justify-content-center flex-column align-items-center">

    {{-- STEP 1 --}}
    <div class="paper shadow p-4 mb-4 bg-white w-100" style="min-width: 600px;">
        <h2 class="fw-bold mb-4 text-center">Step 1: Personal & Region Info</h2>

        {{-- Region Info --}}
        <div class="mb-3 p-3 border rounded bg-light">
            <h5 class="fw-bold mb-3">Region Info</h5>
            <p><strong>Province:</strong> {{ $step1['province_name'] ?? $step1['province'] ?? 'N/A' }}</p>
            <p><strong>Municipality:</strong> {{ $step1['municipality_name'] ?? $step1['municipality'] ?? 'N/A' }}</p>
            <p><strong>Barangay:</strong> {{ $step1['barangay_name'] ?? $step1['barangay'] ?? 'N/A' }}</p>
        </div>

        {{-- Purpose --}}
        <div class="mb-3 p-3 border rounded bg-light">
            <h5 class="fw-bold mb-3">Purpose</h5>
            @if(!empty($step1['purpose']))
                @php
                    $purposes = is_array($step1['purpose']) ? $step1['purpose'] : [$step1['purpose']];
                @endphp
                @foreach($purposes as $idx => $purpose)
                    <span class="badge bg-primary me-2 mb-2">{{ $purpose }}</span>
                    @if(Str::contains($purpose, 'Waiver') && !empty($step1['height_waiver'][$idx] ?? ''))
                        <small class="d-block text-muted ms-2">
                            Height Waiver: {{ $step1['height_waiver'][$idx] }}
                        </small>
                    @endif
                @endforeach
            @endif
            @if(!empty($step1['purpose_others']))
                <div class="mt-2"><strong>Other Purpose:</strong> {{ $step1['purpose_others'] }}</div>
            @endif
        </div>

        {{-- Personal Information --}}
        <div class="mb-3 p-3 border rounded bg-light">
            <h5 class="fw-bold mb-3">Personal Information</h5>
            <p><strong>First Name:</strong> {{ $step1['first_name'] ?? 'N/A' }}</p>
            <p><strong>Last Name:</strong> {{ $step1['last_name'] ?? 'N/A' }}</p>
            <p><strong>Sex:</strong> {{ $step1['sex'] ?? 'N/A' }}</p>
            <p><strong>Civil Status:</strong> {{ $step1['civil_status'] ?? 'N/A' }}</p>
            <p><strong>Place of Origin:</strong> {{ $step1['place_origin'] ?? 'N/A' }}</p>
        </div>

        {{-- Spouse Info --}}
        <div class="mb-3 p-3 border rounded bg-light">
            <h5 class="fw-bold mb-3">Spouse Info</h5>
            <p><strong>Spouse First Name:</strong> {{ $step1['spouse_first_name'] ?? 'N/A' }}</p>
            <p><strong>Spouse Last Name:</strong> {{ $step1['spouse_last_name'] ?? 'N/A' }}</p>
        </div>
    </div>

    {{-- STEP 2 --}}
    <div class="paper shadow p-4 mb-4 bg-white w-100" style="min-width: 600px;">
        <h2 class="fw-bold mb-4 text-center">Step 2: Education & Parental Background</h2>

        <div class="mb-3 p-3 border rounded bg-light">
            <h5>Educational Background</h5>
            <p><strong>Educational Attainment:</strong> {{ $step2['educational_attainment'] ?? 'N/A' }}</p>
            <p><strong>Degree Obtained:</strong> {{ $step2['degree_obtained'] ?? 'N/A' }}</p>
        </div>

        <div class="mb-3 p-3 border rounded bg-light">
            <h5 class="fw-bold">Parental & Grandparent Background</h5>
            <table class="table table-bordered text-sm mb-0">
                <thead class="table-light text-center">
                    <tr>
                        <th>Father Side</th>
                        <th>Mother Side</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- Parents --}}
                    <tr>
                        <td>
                            <p><strong>Name:</strong> {{ $step2['father_name'] ?? 'N/A' }}</p>
                            <p><strong>IP Group:</strong> {{ $step2['father_ipgroup'] ?? 'N/A' }}</p>
                            <p><strong>Origin:</strong> {{ $step2['father_origin'] ?? 'N/A' }}</p>
                        </td>
                        <td>
                            <p><strong>Name:</strong> {{ $step2['mother_name'] ?? 'N/A' }}</p>
                            <p><strong>IP Group:</strong> {{ $step2['mother_ipgroup'] ?? 'N/A' }}</p>
                            <p><strong>Origin:</strong> {{ $step2['mother_origin'] ?? 'N/A' }}</p>
                        </td>
                    </tr>
                    {{-- Grandfathers --}}
                    <tr>
                        <td>
                            <p><strong>Grandfather:</strong> {{ $step2['father_grandfather_name'] ?? 'N/A' }}</p>
                            <p><strong>IP Group:</strong> {{ $step2['father_grandfather_ipgroup'] ?? 'N/A' }}</p>
                            <p><strong>Origin:</strong> {{ $step2['father_grandfather_origin'] ?? 'N/A' }}</p>
                        </td>
                        <td>
                            <p><strong>Grandfather:</strong> {{ $step2['mother_grandfather_name'] ?? 'N/A' }}</p>
                            <p><strong>IP Group:</strong> {{ $step2['mother_grandfather_ipgroup'] ?? 'N/A' }}</p>
                            <p><strong>Origin:</strong> {{ $step2['mother_grandfather_origin'] ?? 'N/A' }}</p>
                        </td>
                    </tr>
                    {{-- Grandmothers --}}
                    <tr>
                        <td>
                            <p><strong>Grandmother:</strong> {{ $step2['father_grandmother_name'] ?? 'N/A' }}</p>
                            <p><strong>IP Group:</strong> {{ $step2['father_grandmother_ipgroup'] ?? 'N/A' }}</p>
                            <p><strong>Origin:</strong> {{ $step2['father_grandmother_origin'] ?? 'N/A' }}</p>
                        </td>
                        <td>
                            <p><strong>Grandmother:</strong> {{ $step2['mother_grandmother_name'] ?? 'N/A' }}</p>
                            <p><strong>IP Group:</strong> {{ $step2['mother_grandmother_ipgroup'] ?? 'N/A' }}</p>
                            <p><strong>Origin:</strong> {{ $step2['mother_grandmother_origin'] ?? 'N/A' }}</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mb-3 p-3 border rounded bg-light">
            <h5>Land Matter</h5>
            <p><strong>Homestead No:</strong> {{ $step2['homestead_no'] ?? 'N/A' }}</p>
            <p><strong>Lot No:</strong> {{ $step2['lot_no'] ?? 'N/A' }}</p>
            <p><strong>Issuance Date:</strong> {{ $step2['issuance_date'] ?? 'N/A' }}</p>
            <p><strong>Area:</strong> {{ $step2['area'] ?? 'N/A' }}</p>
            <p><strong>Location:</strong> {{ $step2['location'] ?? 'N/A' }}</p>
        </div>

        <div class="mb-3 p-3 border rounded bg-light">
            <h5>Applicant Pledge</h5>
            <p><strong>Name:</strong> {{ $step2['applicant_name'] ?? 'N/A' }}</p>
            <p><strong>Date Accomplished:</strong> {{ $step2['date_accomplishment'] ?? 'N/A' }}</p>
        </div>
    </div>

    {{-- STEP 3 --}}
    <div class="paper shadow p-4 mb-4 bg-white w-100" style="min-width: 600px;">
        <h2 class="fw-bold mb-4 text-center">Step 3: Genealogy (Father Side)</h2>
        <div class="mb-3 p-3 border rounded bg-light">
            <h5>Applicant</h5>
            <p><strong>First Name:</strong> {{ $step3['applicant_first_name'] ?? 'N/A' }}</p>
            <p><strong>Last Name:</strong> {{ $step3['applicant_last_name'] ?? 'N/A' }}</p>
            <p><strong>Origin:</strong> {{ $step3['applicant_origin'] ?? 'N/A' }}</p>
            <p><strong>IP Group:</strong> {{ $step3['applicant_ipgroup'] ?? 'N/A' }}</p>
        </div>

        @foreach (['father','grandfather','grandmother','great_grandfather','great_grandmother'] as $rel)
            <div class="mb-3 p-3 border rounded bg-light">
                <h5 class="fw-bold">{{ ucwords(str_replace('_',' ', $rel)) }}</h5>
                <p><strong>First Name:</strong> {{ $step3[$rel.'_first_name'] ?? 'N/A' }}</p>
                <p><strong>Last Name:</strong> {{ $step3[$rel.'_last_name'] ?? 'N/A' }}</p>
                <p><strong>Origin:</strong> {{ $step3[$rel.'_origin'] ?? 'N/A' }}</p>
                <p><strong>IP Group:</strong> {{ $step3[$rel.'_ipgroup'] ?? 'N/A' }}</p>
            </div>
        @endforeach
    </div>

    {{-- STEP 4 --}}
    <div class="paper shadow p-4 mb-4 bg-white w-100" style="min-width: 600px;">
        <h2 class="fw-bold mb-4 text-center">Step 4: Genealogy (Mother Side)</h2>

        <div class="mb-3 p-3 border rounded bg-light">
            <h5>Mother</h5>
            <p><strong>First Name:</strong> {{ $step4['mother_first_name'] ?? 'N/A' }}</p>
            <p><strong>Last Name:</strong> {{ $step4['mother_last_name'] ?? 'N/A' }}</p>
            <p><strong>Origin:</strong> {{ $step4['mother_origin'] ?? 'N/A' }}</p>
            <p><strong>IP Group:</strong> {{ $step4['mother_ipgroup'] ?? 'N/A' }}</p>
        </div>

        @foreach (['grandfather','grandmother','great_grandfather','great_grandmother'] as $rel)
            <div class="mb-3 p-3 border rounded bg-light">
                <h5 class="fw-bold">{{ ucwords(str_replace('_',' ', $rel)) }}</h5>
                <p><strong>First Name:</strong> {{ $step4[$rel.'_first_name'] ?? 'N/A' }}</p>
                <p><strong>Last Name:</strong> {{ $step4[$rel.'_last_name'] ?? 'N/A' }}</p>
                <p><strong>Origin:</strong> {{ $step4[$rel.'_origin'] ?? 'N/A' }}</p>
                <p><strong>IP Group:</strong> {{ $step4[$rel.'_ipgroup'] ?? 'N/A' }}</p>
            </div>
        @endforeach
    </div>

    {{-- STEP 5 --}}
    <div class="paper shadow p-4 mb-4 bg-white w-100" style="min-width: 600px;">
        <h2 class="fw-bold mb-4 text-center">Step 5: Uploaded Documents</h2>

        <div class="mb-3 p-3 border rounded bg-light">
            @if($application->applicant_picture)
                <p><strong>Applicant Picture:</strong> 
                    <a href="{{ asset('storage/'.$application->applicant_picture) }}" target="_blank">View</a>
                </p>
            @endif
            @if($application->signature)
                <p><strong>Signature:</strong> 
                    <a href="{{ asset('storage/'.$application->signature) }}" target="_blank">View</a>
                </p>
            @endif
            @if($application->tribal_certificate)
                <p><strong>Tribal Certificate:</strong> 
                    <a href="{{ asset('storage/'.$application->tribal_certificate) }}" target="_blank">View</a>
                </p>
            @endif
        </div>
    </div>

    {{-- Actions --}}
    <div class="d-flex justify-content-between mt-4 w-100" style="min-width: 600px;">
        <a href="{{ route('applicant.coc.step5') }}" class="btn btn-secondary">BACK</a>
        <form action="{{ route('applicant.coc.submit', $application->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success">CONFIRM & SUBMIT</button>
        </form>
    </div>
</div>
@endsection
