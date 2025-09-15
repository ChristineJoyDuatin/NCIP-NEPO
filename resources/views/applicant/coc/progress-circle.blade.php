@php
    $currentStep = $currentStep ?? 1;
    $totalSteps = 6;
@endphp

<div class="d-flex justify-content-between mb-4">
    @for($i = 1; $i <= $totalSteps; $i++)
        <div class="text-center">
            <div class="circle {{ $i <= $currentStep ? 'active' : '' }}">
                {{ $i }}
            </div>
            <small class="{{ $i <= $currentStep ? 'text-success' : 'text-muted' }}">Step {{ $i }}</small>
        </div>
        @if($i < $totalSteps)
            <div class="flex-grow-1 d-flex align-items-center">
                <div class="line {{ $i < $currentStep ? 'active' : '' }}"></div>
            </div>
        @endif
    @endfor
</div>

<style>
.circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    color: #6c757d;
    border: 2px solid #e9ecef;
    margin: 0 auto;
}
.circle.active {
    background-color: #28a745;
    color: white;
    border-color: #28a745;
}
.line {
    height: 4px;
    background-color: #e9ecef;
    flex-grow: 1;
    margin: 0 5px;
    border-radius: 2px;
}
.line.active {
    background-color: #28a745;
}
</style>
