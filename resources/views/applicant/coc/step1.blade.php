@extends('layouts.applicant')

@section('title', 'COC Form')
@section('page-title', 'NCIP COC Form 1')

@section('content')
@include('applicant.coc.progress-circle', ['currentStep' => 1])

<div class="container-fluid px-2 px-md-4 py-3 py-md-4">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-11 col-md-10 col-lg-8 col-xl-7">
            
            {{-- ✅ ERROR SUMMARY ALERT --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-exclamation-triangle me-2 mt-1"></i>
                        <div class="flex-grow-1">
                            <strong>May {{ $errors->count() }} error(s) sa iyong form:</strong>
                            <ul class="mb-0 mt-2 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li class="mb-1">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="form-card">
                <div class="card-header">
                    <h2 class="card-title">NCIP COC Form 1</h2>
                </div>

                <div class="card-body">
                    <form id="step1Form" action="{{ route('applicant.coc.step1.store') }}" method="POST">
                        @csrf

                        {{-- Region Info --}}
                        <div class="form-section">
                            <h4 class="section-title">Region Information</h4>

                            <div class="form-group">
                                <label class="form-label required" for="provinceSearch">Province</label>
                                <div class="searchable-select">
                                    <input type="text" 
                                           id="provinceSearch" 
                                           class="form-control search-input @error('province') is-invalid @enderror" 
                                           placeholder="Search province" 
                                           autocomplete="address-level1"
                                           required
                                           value="{{ old('province_name', session('coc_step1.province_name') ?? '') }}">
                                    <i class="fas fa-chevron-down dropdown-icon"></i>
                                    <input type="hidden" name="province" id="province" required value="{{ old('province', session('coc_step1.province') ?? '') }}">
                                    <input type="hidden" name="province_name" id="province_name" required value="{{ old('province_name', session('coc_step1.province_name') ?? '') }}">
                                    <ul id="provinceList" class="dropdown-list" role="listbox"></ul>
                                </div>
                                @error('province')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label required" for="municipalitySearch">Municipality</label>
                                <div class="searchable-select">
                                    <input type="text" 
                                           id="municipalitySearch" 
                                           class="form-control search-input @error('municipality') is-invalid @enderror" 
                                           placeholder="Search municipality" 
                                           autocomplete="address-level2"
                                           required
                                           value="{{ old('municipality_name', session('coc_step1.municipality_name') ?? '') }}">
                                    <i class="fas fa-chevron-down dropdown-icon"></i>
                                    <input type="hidden" name="municipality" id="municipality" required value="{{ old('municipality', session('coc_step1.municipality') ?? '') }}">
                                    <input type="hidden" name="municipality_name" id="municipality_name" required value="{{ old('municipality_name', session('coc_step1.municipality_name') ?? '') }}">
                                    <ul id="municipalityList" class="dropdown-list" role="listbox"></ul>
                                </div>
                                @error('municipality')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label required" for="barangaySearch">Barangay</label>
                                <div class="searchable-select">
                                    <input type="text" 
                                           id="barangaySearch" 
                                           class="form-control search-input @error('barangay') is-invalid @enderror" 
                                           placeholder="Search barangay" 
                                           autocomplete="address-level3"
                                           required
                                           value="{{ old('barangay_name', session('coc_step1.barangay_name') ?? '') }}">
                                    <i class="fas fa-chevron-down dropdown-icon"></i>
                                    <input type="hidden" name="barangay" id="barangay" required value="{{ old('barangay', session('coc_step1.barangay') ?? '') }}">
                                    <input type="hidden" name="barangay_name" id="barangay_name" required value="{{ old('barangay_name', session('coc_step1.barangay_name') ?? '') }}">
                                    <ul id="barangayList" class="dropdown-list" role="listbox"></ul>
                                </div>
                                @error('barangay')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Purpose --}}
                        <div class="form-section">
                            <legend class="form-label">Purpose: (Check only one box)</legend>
                            @php
                                $purposes = [
                                    'Scholarship (SCH)','Local Employment (LE)','Land Matter (LM)','Civil Service Commission (CSC)',
                                    'IPMR (IPMR)','Cert. of Tribal Marriage (CTM)','Travel Abroad (TA)','NAPOLCOM Requirement (PNP)',
                                    'BJMP: Age Waiver (AW)','BuCor: Age Waiver (AW)','BFP: Age Waiver (AW)','AFP: Age Waiver (AW)'
                                ];
                                $oldPurpose = session('coc_step1.purpose', []);
                            @endphp

                            <fieldset>
                                <legend class="visually-hidden">Select purposes</legend>
                                <div class="checkbox-grid">
                                    @foreach ($purposes as $key => $purpose)
                                        <label class="checkbox-item">
                                            <input type="checkbox" 
                                                   name="purpose[]" 
                                                   value="{{ $purpose }}" 
                                                   id="purpose{{ $key }}"
                                                   autocomplete="off"
                                                   {{ is_array($oldPurpose) && in_array($purpose, $oldPurpose) ? 'checked' : '' }}>
                                            <span>{{ $purpose }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                            @error('purpose')
                                <div class="invalid-feedback d-block mt-2">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror

                            <div class="form-group mt-3">
                                <label class="form-label" for="purpose_others">Others (specify)</label>
                                <input type="text" 
                                       id="purpose_others"
                                       name="purpose_others" 
                                       class="form-control @error('purpose_others') is-invalid @enderror" 
                                       placeholder="Type if not listed above"
                                       autocomplete="off"
                                       value="{{ old('purpose_others', session('coc_step1.purpose_others') ?? '') }}">
                                @error('purpose_others')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Personal Information --}}
                        <div class="form-section">
                            <h4 class="section-title">Personal Information</h4>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label required" for="first_name">First Name</label>
                                        <input type="text" 
                                               id="first_name"
                                               name="first_name" 
                                               class="form-control @error('first_name') is-invalid @enderror" 
                                               autocomplete="given-name"
                                               required
                                               value="{{ old('first_name', $user->first_name ?? session('coc_step1.first_name', '')) }}">
                                        @error('first_name')
                                            <div class="invalid-feedback d-block">
                                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label required" for="last_name">Last Name</label>
                                        <input type="text" 
                                               id="last_name"
                                               name="last_name" 
                                               class="form-control @error('last_name') is-invalid @enderror" 
                                               autocomplete="family-name"
                                               required
                                               value="{{ old('last_name', $user->last_name ?? session('coc_step1.last_name', '')) }}">
                                        @error('last_name')
                                            <div class="invalid-feedback d-block">
                                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label required" for="sex">Sex</label>
                                        <select name="sex" id="sex" class="form-control @error('sex') is-invalid @enderror" autocomplete="sex" required>
                                            <option value="">Select</option>
                                            <option value="Male" {{ old('sex', session('coc_step1.sex', '')) == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('sex', session('coc_step1.sex', '')) == 'Female' ? 'selected' : '' }}>Female</option>
                                        </select>
                                        @error('sex')
                                            <div class="invalid-feedback d-block">
                                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label required" for="civil_status">Civil Status</label>
                                        <select name="civil_status" id="civil_status" class="form-control @error('civil_status') is-invalid @enderror" autocomplete="off" required>
                                            <option value="">Select</option>
                                            <option value="Single" {{ old('civil_status', session('coc_step1.civil_status', '')) == 'Single' ? 'selected' : '' }}>Single</option>
                                            <option value="Married" {{ old('civil_status', session('coc_step1.civil_status', '')) == 'Married' ? 'selected' : '' }}>Married</option>
                                            <option value="Widowed" {{ old('civil_status', session('coc_step1.civil_status', '')) == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                            <option value="Separated" {{ old('civil_status', session('coc_step1.civil_status', '')) == 'Separated' ? 'selected' : '' }}>Separated</option>
                                        </select>
                                        @error('civil_status')
                                            <div class="invalid-feedback d-block">
                                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label required" for="place_origin">Place of Origin</label>
                                <input type="text" 
                                       id="place_origin"
                                       name="place_origin" 
                                       class="form-control @error('place_origin') is-invalid @enderror" 
                                       autocomplete="off"
                                       required
                                       value="{{ old('place_origin', session('coc_step1.place_origin', '')) }}">
                                @error('place_origin')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label required" for="date_of_birth">Date of Birth</label>
                                        <input type="date" 
                                               id="date_of_birth"
                                               name="date_of_birth" 
                                               class="form-control @error('date_of_birth') is-invalid @enderror"
                                               autocomplete="bday"
                                               required
                                               value="{{ old('date_of_birth', session('coc_step1.date_of_birth', '')) }}">
                                        @error('date_of_birth')
                                            <div class="invalid-feedback d-block">
                                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label required" for="ip_group">IP Group</label>
                                        <input type="text" 
                                               id="ip_group"
                                               name="ip_group" 
                                               class="form-control @error('ip_group') is-invalid @enderror"
                                               autocomplete="off"
                                               required
                                               value="{{ old('ip_group', session('coc_step1.ip_group', '')) }}">
                                        @error('ip_group')
                                            <div class="invalid-feedback d-block">
                                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Spouse Information --}}
                        <div class="form-section">
                            <p class="spouse-note">If married, provide the name of your spouse. If not married, indicate N/A.</p>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="spouse_first_name">First Name</label>
                                        <input type="text" 
                                               name="spouse_first_name" 
                                               id="spouse_first_name"
                                               class="form-control @error('spouse_first_name') is-invalid @enderror"
                                               placeholder="First name"
                                               autocomplete="off"
                                               value="{{ old('spouse_first_name', $user->spouse_first_name ?? '') }}">
                                        @error('spouse_first_name')
                                            <div class="invalid-feedback d-block">
                                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label" for="spouse_last_name">Last Name</label>
                                        <input type="text" 
                                               name="spouse_last_name" 
                                               id="spouse_last_name"
                                               class="form-control @error('spouse_last_name') is-invalid @enderror"
                                               placeholder="Last name"
                                               autocomplete="off"
                                               value="{{ old('spouse_last_name', $user->spouse_last_name ?? '') }}">
                                        @error('spouse_last_name')
                                            <div class="invalid-feedback d-block">
                                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="form-actions">
                            <button type="submit" class="btn-submit">
                                <span class="btn-text">Next Step</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* ✅ ERROR STYLING */
.alert-danger {
    background-color: #f8d7da;
    border: 1px solid #f5c6cb;
    border-left: 4px solid #dc3545;
    color: #721c24;
    border-radius: 6px;
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.alert-danger strong {
    display: block;
    margin-bottom: 0.5rem;
}

.alert-danger ul {
    list-style-position: inside;
}

.alert-danger ul li {
    margin-bottom: 0.25rem;
}

.form-control.is-invalid {
    border-color: #dc3545;
    background-color: #fff5f5;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    animation: shake 0.3s ease-in-out;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.form-control.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.invalid-feedback {
    display: none;
    color: #dc3545;
    font-size: 0.875em;
    margin-top: 0.25rem;
}

.invalid-feedback.d-block {
    display: block !important;
}

.invalid-feedback i {
    margin-right: 0.25rem;
}

/* Existing styles from original file */
.form-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-top:30px;
}

.card-header {
    background: #f8f9fa;
    color: white;
    padding: 1.25rem;
    text-align: center;
}

.card-title {
    margin: 0;
    font-size: clamp(1.1rem, 3.5vw, 1.4rem);
    font-weight: 600;
}

.card-body {
    padding: clamp(1.25rem, 3vw, 2rem);
}

.form-section {
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid #e9ecef;
}

.form-section:last-of-type {
    border-bottom: none;
}

.section-title {
    color: #333;
    font-size: clamp(1rem, 2.8vw, 1.15rem);
    font-weight: 600;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #28a745;
}

.form-group {
    margin-bottom: 1.25rem;
}

.form-label {
    font-weight: 500;
    color: #495057;
    margin-bottom: 0.4rem;
    display: block;
    font-size: clamp(0.85rem, 2.2vw, 0.9rem);
}

.form-label.required::after {
    content: " *";
    color: #dc3545;
}

.visually-hidden {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0,0,0,0);
    white-space: nowrap;
    border: 0;
}

.form-control {
    width: 100%;
    padding: 0.65rem 0.85rem;
    font-size: clamp(0.875rem, 2.3vw, 0.95rem);
    border: 1px solid #ced4da;
    border-radius: 6px;
    transition: border-color 0.2s;
    min-height: 44px;
}

.form-control:focus {
    border-color: #222;
    outline: none;
}

.form-control:disabled {
    background-color: #f5f5f5;
    color: #999;
    cursor: not-allowed;
}

.form-control::placeholder {
    color: #adb5bd;
}

.searchable-select {
    position: relative;
}

.search-input {
    padding-right: 2.5rem;
}

.dropdown-icon {
    position: absolute;
    right: 0.85rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    pointer-events: none;
    font-size: 0.8rem;
    transition: transform 0.2s;
}

.searchable-select:focus-within .dropdown-icon {
    transform: translateY(-50%) rotate(180deg);
}

.dropdown-list {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    max-height: clamp(180px, 40vh, 250px);
    overflow-y: auto;
    border: 1px solid #28a745;
    border-radius: 6px;
    background: white;
    z-index: 1000;
    list-style: none;
    padding: 0;
    margin: 0.25rem 0 0 0;
    display: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.dropdown-list li {
    padding: 0.65rem 0.85rem;
    cursor: pointer;
    border-bottom: 1px solid #f1f1f1;
    font-size: clamp(0.8rem, 2.1vw, 0.9rem);
    transition: background-color 0.15s;
}

.dropdown-list li:hover,
.dropdown-list li.highlighted {
    background: #3e7b27;
    color: white;
}

.dropdown-list li:last-child {
    border-bottom: none;
}

.checkbox-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 0.6rem;
}

.checkbox-item {
    display: flex;
    align-items: center;
    padding: 0.6rem 0.75rem;
    background: #f8f9fa;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.15s;
    margin: 0;
}

.checkbox-item:hover {
    background: #e9ecef;
}

.checkbox-item input[type="checkbox"] {
    margin-right: 0.65rem;
    width: 1.1rem;
    height: 1.1rem;
    accent-color: #28a745;
    cursor: pointer;
}

.checkbox-item span {
    font-size: clamp(0.8rem, 2.1vw, 0.875rem);
    color: #495057;
}

.form-actions {
    padding-top: 1.5rem;
    margin-top: 1rem;
    border-top: 1px solid #e9ecef;
}

.btn-submit {
    width: 100%;
    padding: 0.85rem 1.5rem;
    font-size: clamp(0.95rem, 2.5vw, 1.05rem);
    font-weight: 600;
    border: none;
    border-radius: 6px;
    background: #3e7b27;
    color: white;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-submit:hover:not(:disabled) {
    background: #245524;
}

.btn-submit:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

@media (min-width: 576px) {
    .checkbox-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 575px) {
    .form-control {
        font-size: 16px;
    }
    
    select.form-control {
        font-size: 16px;
    }
}

@media (max-width: 400px) {
    .card-body {
        padding: 1rem;
    }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", async () => {
    const form = document.getElementById("step1Form");
    const submitBtn = form.querySelector(".btn-submit");
    const civilStatusSelect = document.getElementById("civil_status");
    const spouseFirstName = document.getElementById("spouse_first_name");
    const spouseLastName = document.getElementById("spouse_last_name");

    // ✅ AUTO-SCROLL TO FIRST ERROR
    const firstError = document.querySelector('.is-invalid');
    if (firstError) {
        setTimeout(() => {
            firstError.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
            firstError.focus();
        }, 300);
    }

    // ✅ REAL-TIME NAME VALIDATION
    const nameFields = document.querySelectorAll('input[name*="name"]');
    nameFields.forEach(field => {
        field.addEventListener('input', function(e) {
            const value = this.value;
            const regex = /^[a-zA-Z\s\-\.]*$/;
            
            if (!regex.test(value)) {
                this.value = value.replace(/[^a-zA-Z\s\-\.]/g, '');
            }
            
            // Remove error styling if valid
            if (this.value.length > 0 && regex.test(this.value)) {
                this.classList.remove('is-invalid');
                const errorDiv = this.nextElementSibling;
                if (errorDiv && errorDiv.classList.contains('invalid-feedback')) {
                    errorDiv.style.display = 'none';
                }
            }
        });
    });

    // Handle spouse fields based on civil status
    function toggleSpouseFields() {
        const status = civilStatusSelect.value;
        const isNotMarried = ['Single', 'Widowed', 'Separated'].includes(status);
        
        if (isNotMarried) {
            spouseFirstName.value = 'N/A';
            spouseLastName.value = 'N/A';
            spouseFirstName.disabled = true;
            spouseLastName.disabled = true;
        } else {
            if (spouseFirstName.value === 'N/A') spouseFirstName.value = '';
            if (spouseLastName.value === 'N/A') spouseLastName.value = '';
            spouseFirstName.disabled = false;
            spouseLastName.disabled = false;
        }
    }

    toggleSpouseFields();
    civilStatusSelect.addEventListener('change', toggleSpouseFields);

    // Load location data
    try {
        const [provincesRes, municipalitiesRes, barangaysRes] = await Promise.all([
            fetch('/data/
