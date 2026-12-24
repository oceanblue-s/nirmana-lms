<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// === PUBLIC WEBSITE ===
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/katalog', [PublicController::class, 'catalog'])->name('catalog');
Route::get('/program/{slug}', [PublicController::class, 'programDetail'])->name('program.detail');
Route::get('/trainer', [PublicController::class, 'trainers'])->name('trainers');
Route::get('/blog', [PublicController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PublicController::class, 'postDetail'])->name('post.detail');
Route::get('/iht', [PublicController::class, 'ihtForm'])->name('iht.form');
Route::post('/iht', [PublicController::class, 'ihtStore'])->name('iht.store');
Route::get('/corporate', [PublicController::class, 'corporateForm'])->name('corporate.form');
Route::post('/corporate', [PublicController::class, 'corporateStore'])->name('corporate.store');
Route::get('/verifikasi/{number?}', [PublicController::class, 'verifyCertificate'])->name('verify.certificate');

// Printable Quotation (accessible to corporate PIC via unique ID)
Route::get('/quotation/{quotation}', [CheckoutController::class, 'showQuotation'])->name('quotation.show');

// === AUTH ===
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/auth/google', [AuthController::class, 'googleRedirect'])->name('auth.google');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Public Certificate Preview / Verification Print
Route::get('/sertifikat/{certificateNumber}', [StudentController::class, 'showCertificate'])->name('certificate.show');

// === STUDENT PORTAL, LMS & CHECKOUT ===
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/belajar/{slug}/{lessonId?}', [StudentController::class, 'learn'])->name('lms.learn');
    Route::post('/belajar/{slug}/lesson/{lesson}/complete', [StudentController::class, 'completeLesson'])->name('lms.lesson.complete');
    Route::get('/belajar/{slug}/kuis/{quiz}', [StudentController::class, 'showQuiz'])->name('lms.quiz.show');
    Route::post('/belajar/{slug}/kuis/{quiz}', [StudentController::class, 'submitQuiz'])->name('lms.quiz.submit');
    Route::post('/belajar/{slug}/tugas/{assignment}', [StudentController::class, 'submitAssignment'])->name('lms.assignment.submit');
    Route::get('/tiket/{ticketCode}', [StudentController::class, 'showTicket'])->name('ticket.show');

    Route::get('/checkout/{schedule}', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{schedule}', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/invoice/{invoice}', [CheckoutController::class, 'showInvoice'])->name('invoice.show');

    // === ADMIN, FINANCE & TRAINER BACKOFFICE ===
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/program', [AdminController::class, 'programs'])->name('programs');
        Route::post('/program', [AdminController::class, 'storeProgram'])->name('programs.store');
        Route::get('/pembayaran', [AdminController::class, 'payments'])->name('payments');
        Route::post('/pembayaran/{payment}/verify', [AdminController::class, 'verifyPayment'])->name('payments.verify');
        Route::get('/sertifikat', [AdminController::class, 'certificates'])->name('certificates');
        Route::post('/sertifikat/{certificate}/approve', [AdminController::class, 'approveCertificate'])->name('certificates.approve');
        Route::get('/leads', [AdminController::class, 'leads'])->name('leads');
        Route::post('/leads/{lead}', [AdminController::class, 'updateLead'])->name('leads.update');
        Route::get('/check-in', [AdminController::class, 'checkinPage'])->name('checkin');
        Route::post('/check-in', [AdminController::class, 'processCheckIn'])->name('checkin.process');
        Route::get('/pengguna', [AdminController::class, 'users'])->name('users');
    });
});
