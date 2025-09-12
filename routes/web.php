<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\IPController;
use App\Http\Controllers\IPRecordController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AccountApprovalController;
use App\Http\Controllers\StaffAccountController;
use App\Http\Controllers\ApplicantDashboardController; // 🔹 idinagdag
use App\Http\Controllers\COCController; // 🔹 idinagdag para sa COC Form

// 🌐 Public Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// 🔀 Redirect Based on Role (Home Path)
Route::get('/redirect-based-on-role', function () {
    $user = Auth::user();

    if (!$user) {
        return redirect('/login');
    }

    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'staff':
            return redirect()->route('staff.dashboard');
        case 'ip': // ✅ palitan kung 'indigenous' o iba ang value sa users table
            return redirect()->route('applicant.dashboard');
        default:
            return redirect()->route('dashboard');
    }
});

// 🛡️ Authentication Routes
require __DIR__ . '/auth.php';

// 🔐 Protected Routes for Authenticated & Verified Users
Route::middleware(['auth', 'verified'])->group(function () {

    // 📊 Dashboard Routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/staff/dashboard', [StaffController::class, 'index'])->name('staff.dashboard');
    Route::get('/ip/dashboard', [IPController::class, 'index'])->name('ip.dashboard');

    // 👤 Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 🗂 IP Records Routes
    Route::prefix('admin/ip-records')->name('ip_records.')->group(function () {
        Route::get('/', [IPRecordController::class, 'index'])->name('index');
        Route::get('/create', [IPRecordController::class, 'create'])->name('create');
        Route::post('/', [IPRecordController::class, 'store'])->name('store');
        Route::get('/archive', [IPRecordController::class, 'archive'])->name('archive');
        Route::post('/{id}/restore', [IPRecordController::class, 'restore'])->name('restore');
        Route::get('/{id}', [IPRecordController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [IPRecordController::class, 'edit'])->name('edit');
        Route::put('/{id}', [IPRecordController::class, 'update'])->name('update');
        Route::delete('/{id}', [IPRecordController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/transaction', [IPRecordController::class, 'transaction'])->name('transaction');
        Route::get('/download/export', [IPRecordController::class, 'download'])->name('download');
    });

    // 👥 Admin Applicants Routes
    Route::prefix('admin/applicants')->name('admin.applicants.')->group(function () {
        Route::get('/', [AccountApprovalController::class, 'index'])->name('index');
        Route::get('/pending', [AccountApprovalController::class, 'index'])->name('pending');
        Route::post('/{id}/approve', [AccountApprovalController::class, 'approve'])->name('approve');
        Route::post('/{id}/decline', [AccountApprovalController::class, 'decline'])->name('decline');
        Route::get('/accounts', [AccountApprovalController::class, 'approvedAccounts'])->name('accounts');
    });
    
    // 👥 Admin Accounts Routes
    Route::prefix('admin/accounts')->name('admin.accounts.')->group(function () {
        Route::get('/', [AccountController::class, 'index'])->name('index');
        Route::get('/create', [AccountController::class, 'create'])->name('create');
        Route::post('/', [AccountController::class, 'store'])->name('store');
        Route::get('/{account}', [AccountController::class, 'show'])->name('show');
        Route::get('/{account}/edit', [AccountController::class, 'edit'])->name('edit');
        Route::put('/{account}', [AccountController::class, 'update'])->name('update');
        Route::delete('/{account}', [AccountController::class, 'destroy'])->name('destroy');
        Route::get('/archive', [AccountController::class, 'archivedAccounts'])->name('archive');
        Route::post('/{id}/archive', [AccountController::class, 'archive'])->name('archiveAccount');
        Route::post('/{id}/restore', [AccountController::class, 'restore'])->name('restore');
    });

    // 👥 Staff Account Routes
    Route::prefix('staff/accounts')->name('staff.accounts.')->group(function () {
        Route::get('/', [StaffAccountController::class, 'index'])->name('index');
        Route::get('/create', [StaffAccountController::class, 'create'])->name('create');
        Route::post('/', [StaffAccountController::class, 'store'])->name('store');
        Route::get('/{account}', [StaffAccountController::class, 'show'])->name('show');
    });

    // 👤 Staff Profile & Review
    Route::view('/staff/profile', 'staff.profile')->name('staff.profile');
    Route::view('/staff/review', 'staff.review')->name('staff.review');
});
Route::prefix('applicant')->name('applicant.')->middleware('auth:applicant')->group(function () {
    // Dashboard/Profile
    Route::get('/dashboard', [ApplicantDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ApplicantDashboardController::class, 'profile'])->name('profile');

    // COC Multi-Step Form
    Route::get('/coc', [ApplicantDashboardController::class, 'coc'])->name('coc'); // info/landing page

    Route::get('/coc/form/step1', [ApplicantDashboardController::class, 'showCocFormStep1'])->name('coc.step1');
    Route::post('/coc/form/step1', [ApplicantDashboardController::class, 'saveCocStep1'])->name('coc.step1.save');

    Route::get('/coc/form/step2', [ApplicantDashboardController::class, 'showCocFormStep2'])->name('coc.step2');
    Route::post('/coc/form/step2', [ApplicantDashboardController::class, 'saveCocStep2'])->name('coc.step2.save');

    Route::get('/coc/form/step3', [ApplicantDashboardController::class, 'showCocFormStep3'])->name('coc.step3');
    Route::post('/coc/form/step3', [ApplicantDashboardController::class, 'saveCocStep3'])->name('coc.step3.save');

    Route::get('/coc/form/step4', [ApplicantDashboardController::class, 'showCocFormStep4'])->name('coc.step4');
    Route::post('/coc/form/step4', [ApplicantDashboardController::class, 'saveCocStep4'])->name('coc.step4.save');

    Route::get('/coc/form/step5', [ApplicantDashboardController::class, 'showCocFormStep5'])->name('coc.step5');
    Route::post('/coc/form/step5', [ApplicantDashboardController::class, 'saveCocStep5'])->name('coc.step5.save');

    // Final submit if needed
    Route::post('/coc/submit', [ApplicantDashboardController::class, 'submitCoc'])->name('coc.submit');

    // Track Status
    Route::get('/track-status', [ApplicantDashboardController::class, 'trackStatus'])->name('track-status');
});


// 🚪 Logout
Route::post('/logout', function () {
    if (Auth::guard('applicant')->check()) {
        Auth::guard('applicant')->logout();
    } else {
        Auth::logout();
    }
    return redirect('/login');
})->name('logout');
