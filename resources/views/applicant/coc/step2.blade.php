@extends('layouts.applicant')

@section('title', 'COC Form')
@section('page-title', 'NCIP COC Form 2')

@section('content')
<div class="container py-4">
    <div class="container-card">

        <h2 class="fw-bold mb-3 text-center">NATIONAL COMMISSION ON INDIGENOUS PEOPLES</h2>
        <p class="text-center mb-4">
            <strong>Direction:</strong> The information below will be used to fill out Certificate of Confirmation.<br>
            Please fill out this form as completely and accurately as possible.
        </p>

        <form action="{{ route('applicant.coc.step2.save') }}" method="POST">
            @csrf

            {{-- Educational Background --}}
            <div class="mb-4 p-3 border rounded">
                <h4 class="fw-bold mb-3">II. Educational Background</h4>
                <div class="mb-3">
                    <select name="educational_attainment" class="form-control" required>
                        <option value="">Highest Educational Attainment</option>
                        <option value="Elementary">Elementary</option>
                        <option value="High School">High School</option>
                        <option value="College">College</option>
                        <option value="Post Graduate">Post Graduate</option>
                    </select>
                </div>
                <div class="mb-3">
                    <input type="text" name="degree_obtained" placeholder="Degree Obtained" class="form-control">
                </div>
            </div>

            {{-- Parental Background --}}
            <div class="mb-4 p-3 border rounded">
                <h4 class="fw-bold mb-3">III. Parental Background</h4>
            
                <table class="table table-bordered text-sm mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Father</th>
                            <th>Mother (use mother’s maiden name)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Parent Info -->
                        <tr>
                            <td><input type="text" name="father_name" placeholder="Name" class="form-control"></td>
                            <td><input type="text" name="mother_name" placeholder="Name" class="form-control"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="father_ipgroup" placeholder="IP Group" class="form-control"></td>
                            <td><input type="text" name="mother_ipgroup" placeholder="IP Group" class="form-control"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="father_origin" placeholder="Place of Origin" class="form-control"></td>
                            <td><input type="text" name="mother_origin" placeholder="Place of Origin" class="form-control"></td>
                        </tr>
            
                        <!-- Grandparents -->
                        <tr class="fw-bold text-center table-secondary">
                            <td colspan="2">Grandparents</td>
                        </tr>
                        <tr>
                            <td><input type="text" name="father_grandfather_name" placeholder="Grandfather Name" class="form-control"></td>
                            <td><input type="text" name="mother_grandfather_name" placeholder="Grandfather Name" class="form-control"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="father_grandfather_ipgroup" placeholder="IP Group" class="form-control"></td>
                            <td><input type="text" name="mother_grandfather_ipgroup" placeholder="IP Group" class="form-control"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="father_grandfather_origin" placeholder="Place of Origin" class="form-control"></td>
                            <td><input type="text" name="mother_grandfather_origin" placeholder="Place of Origin" class="form-control"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="father_grandmother_name" placeholder="Grandmother Name" class="form-control"></td>
                            <td><input type="text" name="mother_grandmother_name" placeholder="Grandmother Name" class="form-control"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="father_grandmother_ipgroup" placeholder="IP Group" class="form-control"></td>
                            <td><input type="text" name="mother_grandmother_ipgroup" placeholder="IP Group" class="form-control"></td>
                        </tr>
                        <tr>
                            <td><input type="text" name="father_grandmother_origin" placeholder="Place of Origin" class="form-control"></td>
                            <td><input type="text" name="mother_grandmother_origin" placeholder="Place of Origin" class="form-control"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            

            {{-- Land Matter Certification --}}
            <div class="mb-4 p-3 border rounded">
                <div class="form-check mb-3">
                    <input type="checkbox" name="land_matter" value="1" class="form-check-input" id="landMatterCheck">
                    <label class="form-check-label" for="landMatterCheck">
                        I. If Purpose of Certification is land matter fill up the following:
                    </label>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="homestead_no" placeholder="Homestead/Free Patent No." class="form-control">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="lot_no" placeholder="Lot No." class="form-control">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="issuance_date" placeholder="Date of Issuance" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="area" placeholder="Area" class="form-control">
                    </div>
                    <div class="col-12">
                        <input type="text" name="location" placeholder="Location" class="form-control">
                    </div>
                </div>
            </div>

            {{-- Applicant Pledge --}}
            <div class="mb-4 p-3 border rounded">
                <h4 class="fw-bold mb-3">IV. Applicant Pledge</h4>
                <p>
                    I <input type="text" name="applicant_name" class="border rounded px-2 py-1">
                    do solemnly swear that all data given in the above information are true
                    and correct to the best of my knowledge and based on authentic records.
                </p>
                <p>
                    I understand that any false information is enough to cause the denial of my application and could
                    subject me to CRIMINAL and/or ADMINISTRATIVE prosecution.
                </p>
                <div class="mb-3">
                    <label class="form-label">Date of Accomplishment</label>
                    <input type="date" name="date_accomplishment" class="form-control">
                </div>
            </div>

            <button type="submit" class="btn btn-success w-100">NEXT</button>
        </form>

    </div>
</div>
@endsection
