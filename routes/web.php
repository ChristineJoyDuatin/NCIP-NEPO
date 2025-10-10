    <?php

    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Facades\Auth;
    use App\Http\Controllers\DashboardController;
    use App\Http\Controllers\ProfileController;
    use App\Http\Controllers\AdminController;
    use App\Http\Controllers\StaffController;
    use App\Http\Controllers\IPController;
    use App\Http\Controllers\IpRecordController;
    use App\Http\Controllers\AccountController;
    use App\Http\Controllers\Admin\AccountApprovalController;
    use App\Http\Controllers\StaffAccountController;
    use App\Http\Controllers\ApplicantDashboardController;
    use App\Http\Controllers\OCRController;
    use Illuminate\Support\Facades\Mail;
    use App\Http\Controllers\SignatureController;
    use App\Http\Controllers\NewsController;
    use App\Http\Controllers\Auth\PasswordResetLinkController;
    use App\Http\Controllers\Auth\NewPasswordController;
    use App\Http\Controllers\Admin\AuditController;


    // 🌐 Public Landing Page
    Route::get('/', [NewsController::class, 'latestNewsPreview'])->name('landingpage');



    Route::get('/about-us', function () {
        return view('admin.content.website.aboutUsMain');
    })->name('about-us');

    Route::get('/iccs-ips-rights', function () {
        return view('admin.content.website.ICCs_IP-Rights');
    })->name('iccs-ips-rights');
    // 🌐 Public Pages
    Route::get('/programs-pps', function () {
        return view('admin.content.website.Program_pps');
    })->name('programs.pps');

    Route::get('/accomplishments', function () {
        return view('admin.content.website.accomplishments');
    })->name('accomplishments');
    // 🌐 Public Landing Pages
    Route::get('/partnership', function () {
        return view('admin.content.website.partnership');
    })->name('partnership');

    Route::get('/contacts', function () {
        return view('admin.content.website.contacts');
    })->name('contacts');

    // 🌐 Public news routes
    Route::get('/news', [NewsController::class, 'publicIndex'])->name('news.public');
    Route::get('/news/{id}', [NewsController::class, 'publicShow'])->name('news.show');

    // 🛠 Admin news routes
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('auth') // kung may login/auth
        ->group(function () {
            Route::get('news', [NewsController::class, 'index'])->name('news.index');
            Route::get('news/create', [NewsController::class, 'create'])->name('news.create');
            Route::post('news', [NewsController::class, 'store'])->name('news.store');
            Route::get('news/{id}/edit', [NewsController::class, 'edit'])->name('news.edit'); 
            Route::put('news/{id}', [NewsController::class, 'update'])->name('news.update');
            Route::delete('news/{id}', [NewsController::class, 'destroy'])->name('news.destroy'); 
            
        });

    // 🔐 Login Page
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    // 🔀 Redirect Based on Role (Home Path)
    Route::get('/redirect-based-on-role', function () {
        if (Auth::check()) {
            $role = Auth::user()->role;
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($role === 'staff') {
                return redirect()->route('staff.dashboard');
            }
        } elseif (Auth::guard('applicant')->check()) {
            return redirect()->route('applicant.dashboard');
        }
        return redirect('/login');
    });

    // 🛡️ Authentication Routes
    require __DIR__.'/auth.php';

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
    ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');

    Route::post('/ocr/scan', [OCRController::class, 'scan'])->name('ocr.scan');
    Route::post('/api/process-signature', [SignatureController::class, 'processSignature'])->name('api.process-signature');

    // 🔹 Additional Signature Routes
    Route::get('/api/signature-preview/{path}', [SignatureController::class, 'getPreview'])->name('api.signature-preview');
    Route::post('/api/compare-signatures', [SignatureController::class, 'compareSignatures'])->name('api.compare-signatures');
    // ✅ TEST EMAIL ROUTE
    Route::get('/test-mail', function () {
        Mail::raw('This is a test email from NCIP system.', function ($message) {
            $message->to('ninoemmanueltadeo@gmail.com') // 🔹 palitan mo ng email mo muna para matest
                    ->subject('Test Mail');
        });

        return 'Test email sent!';
    });

    // 🔐 Authenticated & Verified Routes
    Route::middleware(['auth:web', 'verified'])->group(function () {

        

        // 📝 Approve COC Application (Admin)
        Route::put('/admin/applications/{id}/approve', [AdminController::class, 'approveApplication'])->name('admin.applications.approve');

        // 📊 Dashboards
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/staff/dashboard', [StaffController::class, 'index'])->name('staff.dashboard');
        Route::get('/ip/dashboard', [IPController::class, 'index'])->name('ip.dashboard');
        Route::get('/admin/audit', [AdminController::class, 'auditLog'])->name('admin.audit');
        // 👤 Profile
        Route::prefix('profile')->group(function () {
            Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
        });
    // 🧾 Admin Audit Trail
// 🧾 Admin Audit Trail
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Audit Log (COC Logs)
    Route::get('/audit-log', [App\Http\Controllers\Admin\AuditController::class, 'index'])->name('audit.index');
    Route::get('/audit-log/search', [App\Http\Controllers\Admin\AuditController::class, 'search'])->name('audit.search');
});


       // 🗂 IP Records (Admin)
Route::prefix('admin/ip-records')->name('ip_records.')->group(function () {
    Route::get('/', [IpRecordController::class, 'index'])->name('index');
    Route::get('/create', [IpRecordController::class, 'create'])->name('create');
    Route::post('/', [IpRecordController::class, 'store'])->name('store');
    Route::get('/{id}', [IpRecordController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [IpRecordController::class, 'edit'])->name('edit');
    Route::put('/{id}', [IpRecordController::class, 'update'])->name('update');
    Route::delete('/{id}', [IpRecordController::class, 'destroy'])->name('destroy');
    Route::get('/{id}/transaction', [IpRecordController::class, 'transaction'])->name('transaction');
    Route::get('/download/export', [IpRecordController::class, 'download'])->name('download');

    // ✅ FIXED Certificate routes - remove duplicate and fix naming
    Route::get('/{id}/certificate', [IpRecordController::class, 'showCertificate'])->name('certificate');
    Route::get('/{id}/certificate/pdf', [IpRecordController::class, 'printCertificate'])->name('printCertificate');
    Route::get('/{id}/form-certificate', [IpRecordController::class, 'formCertificate'])->name('formCertificate');
});
// 🗂 Admin Applicants
Route::prefix('admin/applicants')->name('admin.applicants.')->group(function () {

    // Static routes first
    Route::get('/', [AccountApprovalController::class, 'index'])->name('index');
    Route::get('/pending', [AccountApprovalController::class, 'pending'])->name('pending'); 
    Route::get('/accounts', [AccountApprovalController::class, 'approvedAccounts'])->name('accounts');
    Route::post('/accounts/{id}/archive', [AccountApprovalController::class, 'archive'])->name('accounts.archive');
    Route::get('/coc/{id}/view', [AccountApprovalController::class, 'viewCoc'])->whereNumber('id')->name('coc.view');
    Route::post('/search', [AccountApprovalController::class, 'search'])->name('search');
    Route::post('/{application}/coc-approve', [AdminController::class, 'approveApplication'])->name('coc-approve');

    // Dynamic routes last with numeric constraint
    Route::get('/{id}/transaction', [AccountApprovalController::class, 'transaction'])->whereNumber('id')->name('transaction');
    Route::post('/{id}/approve', [AccountApprovalController::class, 'approve'])->whereNumber('id')->name('approve');
    Route::post('/{id}/decline', [AccountApprovalController::class, 'decline'])->whereNumber('id')->name('decline');
    Route::get('/{id}/view', [AccountApprovalController::class, 'view'])->whereNumber('id')->name('view');
    Route::get('/{id}/document', [AccountApprovalController::class, 'viewDocument'])->whereNumber('id')->name('document');
});



    // 🔹 Admin Accounts (CRUD + Archive/Restore)
    Route::prefix('admin/accounts')->name('admin.accounts.')->group(function () {
        Route::get('/', [AccountController::class, 'index'])->name('index');
        Route::get('/create', [AccountController::class, 'create'])->name('create');
        Route::post('/', [AccountController::class, 'store'])->name('store');
         
        Route::get('/{account}', [AccountController::class, 'show'])->name('show');
        Route::get('/{account}/edit', [AccountController::class, 'edit'])->name('edit');
        Route::put('/{account}', [AccountController::class, 'update'])->name('update');
       Route::delete('/{account}', [AccountController::class, 'destroy'])->name('destroy');

    });

    // 🔹 Archived Accounts & IP Records
    Route::prefix('admin/archive')->name('admin.archive.')->group(function () {
        // Accounts archive
        Route::get('/accounts', [AccountController::class, 'archive'])->name('accounts');
        Route::post('/accounts/{type}/{id}/restore', [AccountController::class, 'restore'])
            ->name('accounts.restore');

        // IP Records archive
        Route::get('/ip-records', [IpRecordController::class, 'archivedRecords'])->name('ip_records');
        Route::post('/ip-records/{id}/restore', [IpRecordController::class, 'restore'])->name('ip_records.restore');
        Route::get('/ip-records/{id}/archive', [IpRecordController::class, 'archive'])->name('ip_records.archive');
    });


        // 👥 Staff Accounts
        Route::prefix('staff/accounts')->name('staff.accounts.')->group(function () {
            Route::get('/', [StaffAccountController::class, 'index'])->name('index');
            Route::get('/create', [StaffAccountController::class, 'create'])->name('create');
            Route::post('/', [StaffAccountController::class, 'store'])->name('store');
            Route::get('/{account}', [StaffAccountController::class, 'show'])->name('show');
        });
         // 👤 Staff Profile & Review
    Route::prefix('staff')->name('staff.')->group(function () {
        Route::get('/profile', [StaffController::class, 'profile'])->name('profile');
        Route::get('/review', [StaffController::class, 'review'])->name('review');

        // ✅ Show page with genealogy, documents, and applications tabs
        Route::get('/review/{id}', [StaffController::class, 'show'])->name('review.show');

        Route::post('/review/{id}/approve', [StaffController::class, 'approve'])->name('review.approve');
        Route::post('/review/{id}/return', [StaffController::class, 'return'])->name('review.return');

        // 📝 Review Decision (NEW)
        Route::put('/review/{id}/decision', [StaffController::class, 'decision'])->name('review.decision');
        
        // 🆕 AJAX Routes for real-time updates
        Route::get('/applications/lists', [StaffController::class, 'getApplicationLists'])->name('applications.get-lists');
    });

    });

   // 🔹 Applicant Routes (Multi-step COC Form + Resubmit)
Route::prefix('applicant')->name('applicant.')->middleware('auth:applicant')->group(function () {
    Route::get('/dashboard', [ApplicantDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ApplicantDashboardController::class, 'profile'])->name('profile');
    Route::get('/history', [ApplicantDashboardController::class, 'history'])->name('history');

    // COC Multi-step Form - FIXED STRUCTURE
    Route::prefix('coc')->name('coc.')->group(function () {
        Route::get('/', [ApplicantDashboardController::class, 'coc'])->name('index');
        
        // ✅ Alias para sa route('applicant.coc.application')
        Route::get('/application', [ApplicantDashboardController::class, 'coc'])->name('application');
        
        // ✅ REAPPLICATION ROUTE - TAMA NA ANG PATH
        Route::get('/start-with-old-data', [ApplicantDashboardController::class, 'startNewApplicationWithOldData'])
            ->name('start-new-with-old-data');

        // Multi-step form routes
        Route::get('/form/step1', [ApplicantDashboardController::class, 'showCocFormStep1'])->name('step1');
        Route::post('/form/step1', [ApplicantDashboardController::class, 'saveCocStep1'])->name('step1.store');
        Route::get('/form/step2', [ApplicantDashboardController::class, 'showCocFormStep2'])->name('step2');
        Route::post('/form/step2', [ApplicantDashboardController::class, 'saveCocStep2'])->name('step2.store');
        Route::get('/form/step3/{id?}', [ApplicantDashboardController::class, 'showCocFormStep3'])->name('step3');
        Route::post('/form/step3/{id?}', [ApplicantDashboardController::class, 'saveCocStep3'])->name('step3.store');
        Route::get('/form/step4/{id?}', [ApplicantDashboardController::class, 'showCocFormStep4'])->name('step4');
        Route::post('/form/step4/{id?}', [ApplicantDashboardController::class, 'saveCocStep4'])->name('step4.store');
        Route::get('/form/step5/{id?}', [ApplicantDashboardController::class, 'showCocFormStep5'])->name('step5');
        Route::post('/form/step5/{id?}', [ApplicantDashboardController::class, 'saveCocStep5'])->name('step5.store');
        Route::get('/preview/{id}', [ApplicantDashboardController::class, 'previewCoc'])->name('preview');
        Route::post('/submit/{id}', [ApplicantDashboardController::class, 'submitCoc'])->name('submit');
    });

    // Track Status
    Route::get('/track-status', [ApplicantDashboardController::class, 'trackStatus'])->name('track-status');

    // ✅ Resubmit
    Route::prefix('coc/resubmit')->name('coc.resubmit.')->group(function () {
        Route::get('/{application}', [ApplicantDashboardController::class, 'showResubmit'])->name('show');
        Route::post('/{application}', [ApplicantDashboardController::class, 'submitResubmit'])->name('post');
        Route::get('/step/{step}/{application}', [ApplicantDashboardController::class, 'resubmitToStep'])->name('step');
    });
});
    // 🚪 Logout for all guards
    Route::post('/logout', function () {
        if (Auth::guard('applicant')->check()) {
            Auth::guard('applicant')->logout();
        } else {
            Auth::guard('web')->logout(); // admin + staff share web guard
        }
        return redirect('/login');
    })->name('logout');
