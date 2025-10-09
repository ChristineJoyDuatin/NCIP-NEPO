@extends('layouts.admin')
@section('title', 'COC Certificate')

<style>
    :root {
        --primary-green: #3E7B27;
        --primary-green-hover: #2f5f1e;
    }

    .certificate-border {
        box-shadow: inset 0 0 0 2px #d4af37, inset 0 0 0 8px #ffffff, inset 0 0 0 10px #d4af37;
    }

    .certificate-border::before {
        content: '';
        position: absolute;
        top: 30px;
        left: 30px;
        right: 30px;
        bottom: 30px;
        border: 1px solid #e8e8e8;
        pointer-events: none;
    }

    .certificate-seal::after {
        content: '';
        position: absolute;
        width: 100px;
        height: 100px;
        border: 2px solid #f0f7ed;
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    .certificate-name {
        font-family: 'Brush Script MT', cursive, 'Georgia', serif;
        text-shadow: 2px 2px 4px rgba(62, 123, 39, 0.1);
    }

    .certificate-title {
        text-shadow: 2px 2px 4px rgba(62, 123, 39, 0.1);
    }

    .certificate-watermark {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-45deg);
        font-size: 80px;
        color: rgba(62, 123, 39, 0.03);
        font-weight: bold;
        pointer-events: none;
        z-index: 0;
        text-transform: uppercase;
        white-space: nowrap;
        letter-spacing: 10px;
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
        .action-buttons {
            display: none !important;
        }
    }
</style>

@section('content')
<div class="main">
    <div class="container-fluid px-4 py-5">
        @if($coc->coc_status == 'Approved')
            <!-- Certificate Container -->
            <div class="certificate-container mx-auto my-8 p-4 rounded-2xl shadow-2xl" 
                 style="background: linear-gradient(135deg, #3E7B27 0%, #2f5f1e 100%); max-width: 850px;">
                
                <!-- Certificate Paper -->
                <div class="certificate-border bg-white px-10 py-12 rounded-xl relative flex flex-col justify-center" style="min-height: 500px;">
                <div class="certificate-watermark">NCIP</div>
                
                <!-- Header -->
                <div class="text-center mb-8 relative z-10">
                    <!-- Seal -->
                    <div class="certificate-seal w-24 h-24 mx-auto mb-4 rounded-full flex items-center justify-center shadow-lg border-4 border-yellow-600 relative"
                         style="background: linear-gradient(135deg, #3E7B27 0%, #2f5f1e 100%);">
                        <i class="fas fa-certificate text-4xl text-white z-10"></i>
                    </div>
                    
                    <div class="text-xs font-bold tracking-widest uppercase mb-1" style="color: #3E7B27;">NCIP</div>
                    <p class="text-sm text-gray-600 mb-4 font-semibold" style="font-family: Georgia, serif;">
                        National Commission on Indigenous Peoples
                    </p>
                    
                    <div class="text-yellow-700 text-xl my-3">❋ ❋ ❋</div>
                    
                    <h1 class="certificate-title text-4xl font-bold uppercase tracking-wider mb-2" 
                        style="font-family: Georgia, serif; color: #3E7B27; letter-spacing: 4px;">
                        Certificate
                    </h1>
                    <p class="text-lg italic font-semibold text-yellow-800" style="font-family: Georgia, serif;">
                        of Confirmation
                    </p>
                </div>

                <!-- Body -->
                <div class="text-center relative z-10 my-6">
                    <p class="text-base text-gray-700 mb-4 leading-relaxed" style="font-family: Georgia, serif;">
                        This is to certify that
                    </p>
                    
                    <div class="certificate-name font-bold capitalize my-6 py-5 border-t-4 border-b-4 border-yellow-600"
                         style="color: #3E7B27; font-size: 3.5rem; line-height: 1.2;">
                        {{ $coc->applicant->first_name }} {{ $coc->applicant->last_name }}
                    </div>
                    
                    <p class="text-base text-gray-700 mb-4 leading-relaxed" style="font-family: Georgia, serif;">
                        has been officially confirmed as a member of the Indigenous Cultural Community<br>
                        and has met all the required qualifications and standards<br>
                        set forth by the National Commission on Indigenous Peoples.
                    </p>

                    <div class="text-yellow-700 text-xl my-4">❋</div>

                    <div class="text-center mt-6 text-sm text-gray-600" style="font-family: Georgia, serif;">
                        <strong>Date Issued:</strong> {{ $coc->updated_at->format('F d, Y') }}
                    </div>
                </div>

                <!-- Footer / Signature -->
                <div class="flex justify-around mt-10 relative z-10">
                    <div class="text-center min-w-[180px]">
                        <div class="mt-10 pt-2 text-sm font-semibold text-gray-700 border-t-2" 
                             style="border-color: #3E7B27; font-family: Georgia, serif;">
                            Regional Director
                        </div>
                        <div class="text-xs text-gray-500 mt-1">NCIP Regional Office</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons flex gap-3 justify-center mt-6 mb-8">
            <a href="{{ route('admin.applicants.transaction', $coc->applicant->id) }}" 
               class="inline-flex items-center gap-2 px-6 py-2.5 bg-white border-2 rounded-lg font-semibold text-sm transition-all duration-300 hover:shadow-md hover:-translate-y-0.5"
               style="border-color: #3E7B27; color: #3E7B27;"
               onmouseover="this.style.background='#3E7B27'; this.style.color='white';"
               onmouseout="this.style.background='white'; this.style.color='#3E7B27';">
                <i class="fas fa-arrow-left"></i>
                <span>Back to History</span>
            </a>
            
            <button onclick="window.print()" 
                    class="inline-flex items-center gap-2 px-6 py-2.5 text-white border-none rounded-lg font-semibold text-sm transition-all duration-300 hover:shadow-md hover:-translate-y-0.5"
                    style="background: linear-gradient(135deg, #3E7B27 0%, #2f5f1e 100%);">
                <i class="fas fa-print"></i>
                <span>Print Certificate</span>
            </button>
        </div>
        @else
            <!-- Alert for Non-Approved -->
            <div class="max-w-2xl mx-auto my-24">
            <div class="rounded-2xl p-12 shadow-xl text-center border-2"
                 style="background: linear-gradient(135deg, #f0f7ed 0%, #d4edda 100%); border-color: #3E7B27;">
                <h4 class="text-3xl font-bold mb-4" style="color: #3E7B27;">
                    <i class="fas fa-exclamation-circle mr-2"></i> Notice
                </h4>
                <p class="text-gray-700 text-lg mb-2">
                    This COC application is <strong>{{ ucfirst($coc->coc_status) }}</strong> and cannot be viewed as a certificate yet.
                </p>
                <p class="text-gray-600 mt-2">Only approved applications can generate certificates.</p>
                
                <div class="mt-8">
                    <a href="{{ route('admin.applicants.transaction', $coc->applicant->id) }}" 
                       class="inline-flex items-center gap-2 px-8 py-3 bg-white border-2 rounded-full font-semibold transition-all duration-300 hover:shadow-lg hover:-translate-y-0.5"
                       style="border-color: #3E7B27; color: #3E7B27;"
                       onmouseover="this.style.background='#3E7B27'; this.style.color='white';"
                       onmouseout="this.style.background='white'; this.style.color='#3E7B27';">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to History</span>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
