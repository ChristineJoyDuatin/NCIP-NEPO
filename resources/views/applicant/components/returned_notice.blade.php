<div class="container mt-4">
    <div class="status-card shadow-card">
        <!-- Notice Header -->
        <div class="notice-header">
            ⚠️ Document Resubmission Required
        </div>

        <!-- Notice Body -->
        <p class="notice-body">
            {{ $application->remarks ?? 'The required document you submitted is either incomplete or contains unclear details. Please re-upload a new and updated version. Make sure all information is complete and that any images or text are clear and accurate.' }}
        </p>

        <!-- Resubmit Button -->
        <div class="resubmit-container mt-3">
            <a href="{{ route('applicant.coc.resubmit.show', $application->id) }}" class="resubmit-btn">
                Resubmit
            </a>
        </div>

        <!-- Status Label -->
        <p class="status-label status-returned mt-3">Returned</p>
    </div>
</div>
