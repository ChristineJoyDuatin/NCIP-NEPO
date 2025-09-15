@extends('layouts.applicant')

@section('title', 'COC Form')
@section('page-title', 'NCIP COC Form 4')

@section('content')
<div class="container py-4 d-flex justify-content-center">
    <div class="paper-container">
        <div class="paper shadow p-5 bg-white">
            @include('applicant.coc.progress-circle', ['currentStep' => 4])

            <h2 class="fw-bold mb-3 text-center">NCIP COC Form 4 (Genealogy - Mother Side)</h2>

            <form action="{{ route('applicant.coc.step4.store', ['id' => $step4['id'] ?? null]) }}" method="POST">
                @csrf

                {{-- Applicant Mother Ancestor --}}
                <div class="mb-4">
                    <h5 class="fw-bold">Applicant Mother Ancestor</h5>

                    {{-- Mother --}}
                    <h6>Applicant Mother</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name</label>
                            <input type="text" name="mother_first_name" class="form-control" placeholder="First name"
                                   value="{{ old('mother_first_name', $step4['mother_first_name'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="mother_last_name" class="form-control" placeholder="Last name"
                                   value="{{ old('mother_last_name', $step4['mother_last_name'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Place Origin</label>
                            <input type="text" name="mother_origin" class="form-control" placeholder="Place origin"
                                   value="{{ old('mother_origin', $step4['mother_origin'] ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">IP Group</label>
                            <input type="text" name="mother_ipgroup" class="form-control" placeholder="IP group"
                                   value="{{ old('mother_ipgroup', $step4['mother_ipgroup'] ?? '') }}">
                        </div>
                    </div>

                    {{-- Mother-side Ancestors --}}
                    @php
                        $ancestors = [
                            'grandfather' => 'Grandfather',
                            'grandmother' => 'Grandmother',
                            'great_grandfather' => 'Great Grandfather',
                            'great_grandmother' => 'Great Grandmother',
                        ];
                    @endphp

                    @foreach($ancestors as $key => $label)
                        <h6 class="mt-4">Applicant {{ $label }}</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">First Name</label>
                                <input type="text" name="{{ $key }}_first_name" class="form-control" placeholder="First name"
                                       value="{{ old("{$key}_first_name", $step4["{$key}_first_name"] ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" name="{{ $key }}_last_name" class="form-control" placeholder="Last name"
                                       value="{{ old("{$key}_last_name", $step4["{$key}_last_name"] ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Place Origin</label>
                                <input type="text" name="{{ $key }}_origin" class="form-control" placeholder="Place origin"
                                       value="{{ old("{$key}_origin", $step4["{$key}_origin"] ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">IP Group</label>
                                <input type="text" name="{{ $key }}_ipgroup" class="form-control" placeholder="IP group"
                                       value="{{ old("{$key}_ipgroup", $step4["{$key}_ipgroup"] ?? '') }}">
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Buttons --}}
                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('applicant.coc.step3') }}" class="btn btn-secondary">BACK</a>
                    <button type="submit" class="btn btn-success">NEXT</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
