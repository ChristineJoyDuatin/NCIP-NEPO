@extends('layouts.admin')
@section('title', 'COC Certificate')

@push('styles')
<style>
    .certificate-container {
        max-width: 900px;
        margin: 40px auto;
        padding: 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .certificate-paper {
        background: #ffffff;
        padding: 60px;
        border-radius: 10px;
        box-shadow: inset 0 0 0 2px #d4af37, inset 0 0 0 8px #ffffff, inset 0 0 0 10px #d4af37;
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
        width: 80px;
        height: 80px;
        margin: 0 auto 20px;
        background: linear-gradient(135deg, #d4af37 0%, #f4e5a1 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.4);
        border: 3px solid #b8941e;
    }

    .certificate-seal i {
        font-size: 35px;
        color: #ffffff;
    }

    .certificate-title {
        font-family: 'Georgia', serif;
        font-size: 42px;
        font-weight: bold;
        color: #2c3e50;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 3px;
    }

    .certificate-subtitle {
        font-family: 'Georgia', serif;
        font-size: 18px;
        color: #7f8c8d;
        font-style: italic;
        margin-bottom: 40px;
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
        font-size: 48px;
        color: #2c3e50;
        font-weight: bold;
        margin: 30px 0;
        padding: 20px 0;
        border-top: 2px solid #d4af37;
        border-bottom: 2px solid #d4af37;
        text-transform: capitalize;
    }

    .certificate-footer {
        margin-top: 60px;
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
        border-top: 2px solid #2c3e50;
        margin-bottom: 8px;
        padding-top: 40px;
    }

    .signature-label {
        font-family: 'Georgia', serif;
        font-size: 14px;
        color: #7f8c8d;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .certificate-date {
        text-align: center;
        margin-top: 30px;
        font-family: 'Georgia', serif;
        color: #7f8c8d;
        font-size: 14px;
    }

    .certificate-watermark {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-45deg);
        font-size: 100px;
        color: rgba(212, 175, 55, 0.05);
        font-weight: bold;
        pointer-events: none;
        z-index: 0;
        text-transform: uppercase;
    }

    .action-buttons {
        text-align: center;
        margin-top: 30px;
    }

    .btn-print {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 12px 30px;
        border-radius: 25px;
        font-weight: 600;
        transition: transform 0.3s ease;
    }

    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        color: white;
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
        background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
        border: none;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(253, 203, 110, 0.3);
    }

    .alert-custom h4 {
        color: #2c3e50;
        font-weight: bold;
        margin-bottom: 15px;
        font-size: 24px;
    }

    .alert-custom p {
        color: #34495e;
        font-size: 16px;
        margin: 0;
    }
</style>
@endpush

@section('content')
<div class="container mt-5">
    @if($coc->status == 'Approved')
        <div class="certificate-container">
            <div class="certificate-paper">
                <div class="certificate-watermark">NATIONAL COMMISSION ON INDIGENOUS PEOPLES</div>
                
                <div class="certificate-header">
                    <div class="certificate-seal">
                        <i class="fas fa-award"></i>
                    </div>
                    <h1 class="certificate-title">CERTIFICATE OF CONFIRMATION</h1>
                </div>

                <div class="certificate-body">
                    <p class="certificate-text">This is to certify that</p>
                    
                    <div class="certificate-name">
                        {{ $coc->applicant->first_name }} {{ $coc->applicant->last_name }}
                    </div>
                    
                    <p class="certificate-text">
                        has been officially granted a Certificate of Confirmation<br>
                        and has met all the required qualifications and standards.
                    </p>
                </div>

                <div class="certificate-footer">
                    <div class="signature-block">
                        <div class="signature-line"></div>
                        <p class="signature-label">Authorized Signature</p>
                    </div>

                <div class="certificate-date">
                    <p>Issued on: {{ date('F d, Y') }}</p>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <a href="{{ route('admin.applicants.view', $coc->applicant->id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i> Back
            </a>
        </div>
    @else
        <div class="alert-container">
            <div class="alert alert-custom text-center">
                <h4><i class="fas fa-exclamation-circle me-2"></i> Notice</h4>
                <p>This COC application is <strong>{{ ucfirst($coc->status) }}</strong> and cannot be viewed as a certificate yet.</p>
                <div class="mt-4">
                    <a href="{{ route('admin.applicants.view', $coc->applicant->id) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Applicant
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
