@extends('layouts.applicant')

@section('title', 'COC Form - Step 5')
@section('page-title', 'Step 5: Upload Documents')

@section('content')
<div class="container my-5">
    <div class="card shadow-sm p-4 mx-auto" style="max-width: 700px;">
        <h4 class="mb-4 text-center">Upload Required Documents</h4>

        <form action="{{ route('applicant.coc.step5.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Applicant Picture --}}
            <div class="mb-4">
                <label class="form-label fw-bold">Applicant Picture</label>
                <input type="file" name="applicant_picture" class="form-control" required>
                @error('applicant_picture')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            {{-- Signature --}}
            <div class="mb-4">
                <label class="form-label fw-bold">Signature</label>
                <input type="file" name="signature" class="form-control" required>
                @error('signature')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            {{-- Tribal Certificate --}}
            <div class="mb-4">
                <label class="form-label fw-bold">Tribal Certificate</label>
                <input type="file" name="tribal_certificate" class="form-control" required>
                @error('tribal_certificate')
                    <span class="text-danger small">{{ $message }}</span>
                @enderror
            </div>

            {{-- Navigation Buttons --}}
            <div class="d-flex justify-content-between">
                <a href="{{ route('applicant.coc.step4') }}" class="btn btn-outline-secondary px-4">BACK</a>
                <button type="submit" class="btn btn-primary px-4">NEXT: PREVIEW</button>
            </div>
        </form>
    </div>
</div>

<style>
    /* Make inputs larger on mobile */
    @media (max-width: 576px) {
        .card {
            padding: 1.5rem !important;
        }
        .form-label {
            font-size: 0.95rem;
        }
        .btn {
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
        }
    }
</style>
@endsection
