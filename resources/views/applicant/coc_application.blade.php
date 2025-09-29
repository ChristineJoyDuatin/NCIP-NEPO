@php
    $blockedStatuses = ['Under Review', 'Admin Approval'];
@endphp

@if(isset($application) && in_array($application->coc_status, $blockedStatuses))
    {{-- Redirect to track_status if status is Under Review or Admin Approval --}}
    <script>
        window.location.href = "{{ route('applicant.track_status', $application->id) }}";
    </script>
@else
    @extends('layouts.applicant')

    @section('title', 'COC Application')
    @section('page-title', 'Application for Certificate of Confirmation (COC)')

    @section('content')

    <style>
        /* Wrapper */
        .coc-wrapper {
            display: flex;
            justify-content: center;
        }
        /* ... lahat ng CSS mo dito ... */
    </style>

    <div class="coc-wrapper">
        <div class="coc-card">
            <h2 class="coc-title">Apply for Certificate of Confirmation (COC)</h2>
            <p class="coc-desc">
                The Certificate of Confirmation (COC) is an official document issued by the 
                National Commission on Indigenous Peoples (NCIP). It serves as proof of an 
                individual's recognition as a member of an Indigenous Cultural Community (ICC) 
                or Indigenous Peoples (IP) group.
            </p>
            <ul class="coc-list">
                <li>✔ Fill up Information Index Form</li>
                <li>✔ Fill up Genealogy Form</li>
                <li>✔ Certification of IP Membership</li>
                <li>✔ Two (2) identical 2x2 ID photos (Bring to office)</li>
                <li>✔ Two (2) documentary stamps (Pay in office only)</li>
                <li>✔ Birth Certificate</li>
                <li>✔ Certification from the Office of the Tribal Chieftain</li>
            </ul>
            <div class="coc-alert">
                <i class="fas fa-exclamation-triangle"></i>
                <p>
                    Important Notice: Before applying for the Certificate of Confirmation (COC), 
                    ensure you have all the required documents. Incomplete applications may be rejected.
                </p>
            </div>
            <div class="coc-action">
                <a href="{{ route('applicant.coc.step1') }}" class="coc-btn">
                    <i class="fas fa-paper-plane"></i> Request COC
                </a>
            </div>
        </div>
    </div>
    @endsection
@endif
