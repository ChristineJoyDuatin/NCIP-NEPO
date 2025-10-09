@extends('layouts.admin')
@section('title', 'COC Certificate')

@push('styles')
<style>
    :root {
        --primary-green: #3E7B27;
        --primary-green-hover: #2f5f1e;
        --primary-green-light: #f0f7ed;
        --gold: #d4af37;
        --gold-dark: #b8941e;
    }

    .certificate-container {
        max-width: 900px;
        margin: 40px auto;
        padding: 20px;
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-hover) 100%);
        border-radius: 15px;
        box-shadow: 0 20px 60px rgba(62, 123, 39, 0.4);
    }

    .certificate-paper {
        background: #ffffff;
        padding: 60px;
        border-radius: 10px;
        box-shadow: inset 0 0 0 2px var(--gold), inset 0 0 0 8px #ffffff, inset 0 0 0 10px var(--gold);
        position: relative;
        min-height: 600px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .certificate-paper::before {
        content: '';
        position: absolute;
        top: 30px;
        left: 30px;
        right: 30px;
        bottom: 30px;
        border: 1px solid #e8e8e8;
        pointer-events: none;
    }

    .certificate-header {
        text-align: center;
        margin-bottom: 40px;
        position: relative;
        z-index: 1;
    }

    .certificate-seal {
        width: 100px;
        height: 100px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-hover) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 20px rgba(62, 123, 39, 0.4);
        border: 4px solid var(--gold);
        position: relative;
    }

    .certificate-seal::after {
        content: '';
        position: absolute;
        width: 110px;
        height: 110px;
        border: 2px solid var(--primary-green-light);
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .certificate-seal i {
        font-size: 45px;
        color: #ffffff;
        z-index: 1;
    }

    .ncip-logo {
        font-size: 14px;
        color: var(--primary-green);
        font-weight: 700;
        letter-spacing: 2px;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .ncip-full {
        font-family: 'Georgia', serif;
        font-size: 16px;
        color: #555;
        margin-bottom: 25px;
        font-weight: 600;
    }

    .certificate-title {
        font-family: 'Georgia', serif;
        font-size: 48px;
        font-weight: bold;
        color: var(--primary-green);
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 4px;
        text-shadow: 2px 2px 4px rgba(62, 123, 39, 0.1);
    }

    .certificate-subtitle {
        font-family: 'Georgia', serif;
        font-size: 18px;
        color: var(--gold-dark);
        font-style: italic;
        margin-bottom: 40px;
        font-weight: 600;
    }

    .certificate-body {
        text-align: center;
        position: relative;
        z-index: 1;
        margin: 30px 0;
    }

    .certificate-text {
        font-family: 'Georgia', serif;
        font-size: 18px;
        color: #34495e;
        margin-bottom: 20px;
        line-height: 1.8;
    }

    .certificate-name {
        font-family: 'Brush Script MT', cursive, 'Georgia', serif;
        font-size: 52px;
        color: var(--primary-green);
        font-weight: bold;
        margin: 35px 0;
        padding: 25px 0;
        border-top: 3px solid var(--gold);
        border-bottom: 3px solid var(--gold);
        text-transform: capitalize;
        text-shadow: 2px 2px 4px rgba(62, 123, 39, 0.1);
    }

    .certificate-watermark {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-45deg);
        font-size: 100px;
        color: rgba(62, 123, 39, 0.03);
        font-weight: bold;
        pointer-events: none;
        z-index: 0;
        text-transform: uppercase;
        white-space: nowrap;
        letter-spacing: 10px;
    }

    .certificate-footer {
        margin-top: 50px;
        display: flex;
        justify-content: space-around;
        position: relative;
        z-index: 1;
    }

    .signature-block {
        text-align: center;
        min-width: 200px;
    }

    .signature-line {
        border-top: 2px solid var(--primary-green);
        margin-top: 50px;
        padding-top: 10px;
        font-family: 'Georgia', serif;
        font-size: 14px;
        color: #34495e;
        font-weight: 600;
    }

    .signature-title {
        font-size: 12px;
        color: #7f8c8d;
        margin-top: 5px;
    }

    .action-buttons {
        text-align: center;
        margin-top: 30px;
        display: flex;
        gap: 15px;
        justify-content: center;
    }

    .btn-print {
        background: linear-gradient(135deg, var(--primary-green) 0%, var(--primary-green-hover) 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(62, 123, 39, 0.4);
        color: white;
    }

    .btn-back {
        background: white;
        border: 2px solid var(--primary-green);
        color: var(--primary-green);
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-back:hover {
        background: var(--primary-green);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(62, 123, 39, 0.3);
    }

    @media print {
        body * {
            visibility: hidden;
        }
        .certificate-container,
        .certificate-container * {
            visibility: visible;
        }
        .certificate-container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            background: white;
            box-shadow: none;
            border-radius: 0;
            padding: 0;
        }
        .action-buttons,
        .btn-secondary {
            display: none !important;
        }
    }

    .alert-container {
        max-width: 600px;
        margin: 100px auto;
    }

    .alert-custom {
        background: linear-gradient(135deg, var(--primary-green-light) 0%, #d4edda 100%);
        border: 2px solid var(--primary-green);
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(62, 123, 39, 0.2);
    }

    .alert-custom h4 {
        color: var(--primary-green);
        font-weight: bold;
        margin-bottom: 15px;
        font-size: 24px;
    }

    .alert-custom p {
        color: #34495e;
        font-size: 16px;
        margin: 0;
    }

    .certificate-date {
        text-align: center;
        margin-top: 30px;
        font-family: 'Georgia', serif;
        color: #555;
        font-size: 14px;
    }

    .ornament {
        color: var(--gold);
        font-size: 24px;
        margin: 20px 0;
    }
</style>
@endpush

@section('content')
<div class="container mt-5">
    @if($coc->coc_status == 'Approved')
        <div class="certificate-container">
            <div class="certificate-paper">
                <div class="certificate-watermark">NCIP</div>
                
                <div class="certificate-header">
                    <div class="certificate-seal">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div class="ncip-logo">NCIP</div>
                    <p class="ncip-full">National Commission on Indigenous Peoples</p>
                    <div class="ornament">❋ ❋ ❋</div>
                    <h1 class="certificate-title">Certificate</h1>
                    <p class="certificate-subtitle">of Confirmation</p>
                </div>

                <div class="certificate-body">
                    <p class="certificate-text">This is to certify that</p>
                    
                    <div class="certificate-name">
                        {{ $coc->applicant->first_name }} {{ $coc->applicant->last_name }}
                    </div>
                    
                    <p class="certificate-text">
                        has been officially confirmed as a member of the Indigenous Cultural Community<br>
                        and has met all the required qualifications and standards<br>
                        set forth by the National Commission on Indigenous Peoples.
                    </p>

                    <div class="ornament">❋</div>

                    <div class="certificate-date">
                        <strong>Date Issued:</strong> {{ $coc->updated_at->format('F d, Y') }}
                    </div>
                </div>

                <div class="certificate-footer">
                    <div class="signature-block">
                        <div class="signature-line">
                            Regional Director
                        </div>
                        <div class="signature-title">NCIP Regional Office</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="{{ route('admin.applicants.transaction', $coc->applicant->id) }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Back to History
            </a>
            <button onclick="window.print()" class="btn-print">
                <i class="fas fa-print"></i> Print Certificate
            </button>
        </div>
    @else
        <div class="alert-container">
            <div class="alert alert-custom text-center">
                <h4><i class="fas fa-exclamation-circle me-2"></i> Notice</h4>
                <p>This COC application is <strong>{{ ucfirst($coc->coc_status) }}</strong> and cannot be viewed as a certificate yet.</p>
                <p class="mt-2">Only approved applications can generate certificates.</p>
                <div class="mt-4">
                    <a href="{{ route('admin.applicants.transaction', $coc->applicant->id) }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Back to History
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
