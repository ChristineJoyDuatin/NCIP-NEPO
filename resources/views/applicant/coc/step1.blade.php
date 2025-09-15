@extends('layouts.applicant')

@section('title', 'COC Form')
@section('page-title', 'NCIP COC Form 1')

@section('content')
<div class="container py-4 d-flex justify-content-center">
    <div class="paper-container">
        <div class="paper shadow p-5 bg-white">
            @include('applicant.coc.progress-circle', ['currentStep' => 1])

            <h2 class="fw-bold mb-3 text-center">NCIP COC Form 1</h2>

            <form id="step1Form" action="{{ route('applicant.coc.step1.store') }}" method="POST">
                @csrf

                {{-- Region Info --}}
                <h4 class="mb-2">Region Info</h4>
                {{-- Province --}}
                <div class="mb-3 position-relative">
                    <label class="form-label">Province:</label>
                    <input type="text" id="provinceSearch" class="form-control" placeholder="Type or select province" required
                           value="{{ old('province_name', session('coc_step1.province_name') ?? '') }}">
                    <input type="hidden" name="province" id="province" required value="{{ old('province', session('coc_step1.province') ?? '') }}">
                    <input type="hidden" name="province_name" id="province_name" required value="{{ old('province_name', session('coc_step1.province_name') ?? '') }}">
                    <ul id="provinceList" class="dropdown-list"></ul>
                </div>

                {{-- Municipality --}}
                <div class="mb-3 position-relative">
                    <label class="form-label">Municipality:</label>
                    <input type="text" id="municipalitySearch" class="form-control" placeholder="Type or select municipality" required
                           value="{{ old('municipality_name', session('coc_step1.municipality_name') ?? '') }}">
                    <input type="hidden" name="municipality" id="municipality" required value="{{ old('municipality', session('coc_step1.municipality') ?? '') }}">
                    <input type="hidden" name="municipality_name" id="municipality_name" required value="{{ old('municipality_name', session('coc_step1.municipality_name') ?? '') }}">
                    <ul id="municipalityList" class="dropdown-list"></ul>
                </div>

                {{-- Barangay --}}
                <div class="mb-3 position-relative">
                    <label class="form-label">Barangay:</label>
                    <input type="text" id="barangaySearch" class="form-control" placeholder="Type or select barangay" required
                           value="{{ old('barangay_name', session('coc_step1.barangay_name') ?? '') }}">
                    <input type="hidden" name="barangay" id="barangay" required value="{{ old('barangay', session('coc_step1.barangay') ?? '') }}">
                    <input type="hidden" name="barangay_name" id="barangay_name" required value="{{ old('barangay_name', session('coc_step1.barangay_name') ?? '') }}">
                    <ul id="barangayList" class="dropdown-list"></ul>
                </div>

                {{-- Purpose --}}
                <h4 class="mb-2">Purpose (Select as needed)</h4>
                @php
                    $purposes = [
                        'Scholarship (SCH)','Local Employment (LE)','Land Matter (LM)','Civil Service Commission (CSC)',
                        'IPMR (IPMR)','Cert. of Tribal Marriage (CTM)','Travel Abroad (TA)','NAPOLCOM Requirement (PNP)',
                        'BJMP: Age Waiver (AW)','BuCor: Age Waiver (AW)','BFP: Age Waiver (AW)','AFP: Age Waiver (AW)'
                    ];
                    $oldPurpose = session('coc_step1.purpose', []);
                @endphp

                @foreach ($purposes as $key => $purpose)
                    <div class="mb-2">
                        <input type="checkbox" name="purpose[]" value="{{ $purpose }}" id="purpose{{ $key }}"
                               {{ is_array($oldPurpose) && in_array($purpose, $oldPurpose) ? 'checked' : '' }}>
                        <label for="purpose{{ $key }}">{{ $purpose }}</label>
                    </div>
                @endforeach

                <div class="mb-3">
                    <label class="form-label">Others:</label>
                    <input type="text" name="purpose_others" class="form-control" placeholder="If purpose is not listed"
                           value="{{ session('coc_step1.purpose_others') ?? '' }}">
                </div>

                {{-- Personal Information --}}
                <h4 class="mb-2">Personal Information</h4>
                <div class="mb-3">
                    <label class="form-label">First Name:</label>
                    <input type="text" name="first_name" class="form-control" required
                           value="{{ old('first_name', $user->first_name ?? session('coc_step1.first_name', '')) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Last Name:</label>
                    <input type="text" name="last_name" class="form-control" required
                           value="{{ old('last_name', $user->last_name ?? session('coc_step1.last_name', '')) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Sex:</label>
                    <input type="text" name="sex" class="form-control" required
                           value="{{ old('sex', session('coc_step1.sex', '')) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Civil Status:</label>
                    <input type="text" name="civil_status" class="form-control" required
                           value="{{ old('civil_status', session('coc_step1.civil_status', '')) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Place of Origin:</label>
                    <input type="text" name="place_origin" class="form-control" required
                           value="{{ old('place_origin', session('coc_step1.place_origin', '')) }}">
                </div>

                {{-- Date of Birth & IP Group --}}
                <div class="mb-3">
                    <label class="form-label">Date of Birth:</label>
                    <input type="date" name="date_of_birth" class="form-control"
                           value="{{ old('date_of_birth', session('coc_step1.date_of_birth', '')) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">IP Group:</label>
                    <input type="text" name="ip_group" class="form-control"
                           value="{{ old('ip_group', session('coc_step1.ip_group', '')) }}">
                </div>

                {{-- Spouse Info --}}
                <h4 class="mb-2">Spouse Info</h4>
                <div class="mb-3">
                    <label class="form-label">Spouse First Name:</label>
                    <input type="text" name="spouse_first_name" class="form-control"
                           value="{{ old('spouse_first_name', session('coc_step1.spouse_first_name', '')) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Spouse Last Name:</label>
                    <input type="text" name="spouse_last_name" class="form-control"
                           value="{{ old('spouse_last_name', session('coc_step1.spouse_last_name', '')) }}">
                </div>

                {{-- Next Step --}}
                <button type="submit" class="btn btn-success w-100 mt-3">
                    <i class="fas fa-paper-plane me-2"></i> Next: Step 2
                </button>
            </form>
        </div>
    </div>
</div>

{{-- CSS for dropdown --}}
<style>
.dropdown-list {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    max-height: 200px;
    overflow-y: auto;
    border: 1px solid #ccc;
    border-radius: 5px;
    background: white;
    z-index: 1000;
    list-style: none;
    padding: 0;
    margin: 0;
    display: none;
}
.dropdown-list li {
    padding: 8px 10px;
    cursor: pointer;
}
.dropdown-list li:hover {
    background: #f1f1f1;
}
</style>

{{-- JS for searchable dropdown --}}
<script>
document.addEventListener("DOMContentLoaded", async () => {
    const provinces = (await (await fetch('/data/provinces.json')).json()).RECORDS;
    const municipalities = (await (await fetch('/data/mun.json')).json()).RECORDS;
    const barangays = (await (await fetch('/data/brgy.json')).json()).RECORDS;

    function setupSearch(inputId, listId, hiddenId, hiddenNameId, dataset, filterKey, labelKey, parentFilterKey = null, parentInputId = null) {
        const input = document.getElementById(inputId);
        const list = document.getElementById(listId);
        const hidden = document.getElementById(hiddenId);
        const hiddenName = document.getElementById(hiddenNameId);

        input.addEventListener("input", () => {
            const query = input.value.toLowerCase();
            let filtered = dataset.filter(item => item[labelKey].toLowerCase().includes(query));

            // filter by parent
            if (parentFilterKey && parentInputId) {
                const parentVal = document.getElementById(parentInputId).value;
                filtered = filtered.filter(item => item[parentFilterKey] === parentVal);
            }

            list.innerHTML = "";
            filtered.forEach(item => {
                const li = document.createElement("li");
                li.textContent = item[labelKey];
                li.onclick = () => {
                    input.value = item[labelKey];
                    hidden.value = item[filterKey];
                    hiddenName.value = item[labelKey];
                    list.style.display = "none";
                };
                list.appendChild(li);
            });

            list.style.display = filtered.length ? "block" : "none";
        });

        input.addEventListener("blur", () => {
            setTimeout(() => list.style.display = "none", 150);
        });
    }

    setupSearch("provinceSearch", "provinceList", "province", "province_name", provinces, "provCode", "provDesc");
    setupSearch("municipalitySearch", "municipalityList", "municipality", "municipality_name", municipalities, "citymunCode", "citymunDesc", "provCode", "province");
    setupSearch("barangaySearch", "barangayList", "barangay", "barangay_name", barangays, "brgyCode", "brgyDesc", "citymunCode", "municipality");

    // Client-side check before submit
    document.getElementById("step1Form").addEventListener("submit", function(e){
        const province = document.getElementById("province").value;
        const municipality = document.getElementById("municipality").value;
        const barangay = document.getElementById("barangay").value;

        if(!province || !municipality || !barangay){
            e.preventDefault();
            alert("Please select a Province, Municipality, and Barangay from the list.");
        }
    });
});
</script>
@endsection
