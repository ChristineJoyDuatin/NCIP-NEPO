@extends('layouts.applicant')

@section('title', 'COC Form')
@section('page-title', 'NCIP COC Form 3')

@section('content')
<div class="container py-4 d-flex justify-content-center">
    <div class="paper-container">
        <div class="paper shadow p-5 bg-white">
            @include('applicant.coc.progress-circle', ['currentStep' => 3])

            <h2 class="fw-bold mb-3 text-center">NCIP COC Form 3 (Genealogy)</h2>

            <form action="{{ route('applicant.coc.step3.store', ['id' => $step3['id'] ?? null]) }}" method="POST">
                @csrf

                {{-- Full Name of Applicant --}}
                <div class="mb-4">
                    <h5 class="fw-bold">Full Name of Applicant</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" name="applicant_first_name" class="form-control" placeholder="First name"
                                   value="{{ old('applicant_first_name', $step3['applicant_first_name'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="applicant_last_name" class="form-control" placeholder="Last name"
                                   value="{{ old('applicant_last_name', $step3['applicant_last_name'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Place of Origin</label>
                            <input type="text" name="applicant_origin" class="form-control" placeholder="Place origin"
                                   value="{{ old('applicant_origin', $step3['applicant_origin'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">IP Group</label>
                            <input type="text" name="applicant_ipgroup" class="form-control" placeholder="IP group"
                                   value="{{ old('applicant_ipgroup', $step3['applicant_ipgroup'] ?? '') }}">
                        </div>
                    </div>
                </div>

                {{-- Present Address --}}
                <div class="mb-4">
                    <h5 class="fw-bold">Present Address</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Province</label>
                            <input type="text" name="province" class="form-control" placeholder="Province"
                                   value="{{ old('province', $step3['province'] ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Municipality</label>
                            <input type="text" name="municipality" class="form-control" placeholder="Municipality"
                                   value="{{ old('municipality', $step3['municipality'] ?? '') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Barangay</label>
                            <input type="text" name="barangay" class="form-control" placeholder="Barangay"
                                   value="{{ old('barangay', $step3['barangay'] ?? '') }}">
                        </div>
                    </div>
                </div>

                {{-- Genealogy --}}
                @php
                    $ancestors = [
                        'father' => 'Applicant Father',
                        'grandfather' => 'Applicant Grandfather',
                        'grandmother' => 'Applicant Grandmother',
                        'great_grandfather' => 'Applicant Great Grandfather',
                        'great_grandmother' => 'Applicant Great Grandmother',
                    ];
                @endphp

                @foreach($ancestors as $key => $label)
                    <div class="mb-4">
                        <h5 class="fw-bold">{{ $label }}</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">First Name</label>
                                <input type="text" name="{{ $key }}_first_name" class="form-control" placeholder="First name"
                                       value="{{ old("{$key}_first_name", $step3["{$key}_first_name"] ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="{{ $key }}_last_name" class="form-control" placeholder="Last name"
                                       value="{{ old("{$key}_last_name", $step3["{$key}_last_name"] ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Place of Origin</label>
                                <input type="text" name="{{ $key }}_origin" class="form-control" placeholder="Place origin"
                                       value="{{ old("{$key}_origin", $step3["{$key}_origin"] ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">IP Group</label>
                                <input type="text" name="{{ $key }}_ipgroup" class="form-control" placeholder="IP group"
                                       value="{{ old("{$key}_ipgroup", $step3["{$key}_ipgroup"] ?? '') }}">
                            </div>
                        </div>
                    </div>
                @endforeach

                {{-- Buttons --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('applicant.coc.step2') }}" class="btn btn-secondary">BACK</a>
                    <button type="submit" class="btn btn-success">NEXT</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
