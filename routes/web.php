<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ZodiacController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    $testimonials = \App\Models\Testimonial::with('user')
        ->where('is_approved', true)
        ->orderBy('created_at', 'desc')
        ->take(6)
        ->get();
    return view('home', compact('testimonials'));
})->name('home');

// Route Dashboard Universal - redirect berdasarkan status login
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Routes Halaman Statis
Route::view('/about', 'pages.about')->name('about');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/privacy', 'pages.privacy')->name('privacy');

// Route Contact Form (Public)
Route::post('/contact', [App\Http\Controllers\ContactController::class, 'store'])->name('contact.store');

// Routes Autentikasi (khusus untuk tamu/belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register.submit')->middleware('throttle:5,5');
});

// Routes Autentikasi (umum)
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/verify-email/{token}', [App\Http\Controllers\AuthController::class, 'verifyEmail'])->name('verify.email');
Route::get('/forgot-password', [App\Http\Controllers\AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [App\Http\Controllers\AuthController::class, 'forgotPassword'])->name('password.email')->middleware('throttle:3,5');
Route::get('/reset-password/{token}', [App\Http\Controllers\AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password/{token}', [App\Http\Controllers\AuthController::class, 'resetPassword'])->name('password.update');

// Routes Zodiac Publik (dapat diakses semua orang)
Route::get('/zodiac', [ZodiacController::class, 'index'])->name('zodiac.index');
Route::post('/zodiac/check', [ZodiacController::class, 'check'])->name('zodiac.check');
Route::get('/zodiac/result', [ZodiacController::class, 'result'])->name('zodiac.result');
Route::get('/zodiac/all', [ZodiacController::class, 'all'])->name('zodiac.all');


Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Routes Profil
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
    Route::post('/profile/image', [App\Http\Controllers\ProfileController::class, 'updateImage'])->name('profile.image');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

    // Routes Kelola Zodiac
    Route::resource('zodiac', App\Http\Controllers\AdminZodiacController::class);

    // Routes Kelola User
    Route::resource('user', App\Http\Controllers\AdminUserController::class);

    // Routes Kelola Testimonial
    Route::resource('testimonial', App\Http\Controllers\AdminTestimonialController::class);
    Route::post('/testimonial/{testimonial}/approve', [App\Http\Controllers\AdminTestimonialController::class, 'approve'])->name('testimonial.approve');
    Route::post('/testimonial/{testimonial}/reject', [App\Http\Controllers\AdminTestimonialController::class, 'reject'])->name('testimonial.reject');

    // Routes Kelola Kategori Body Fat
    Route::resource('bodyfat-category', App\Http\Controllers\AdminBodyFatCategoryController::class);

    // Routes Kelola MBTI Question
    Route::resource('mbti-questions', App\Http\Controllers\AdminMbtiController::class);
    Route::get('/mbti-results', [App\Http\Controllers\AdminMbtiController::class, 'results'])->name('mbti.results');
    Route::get('/mbti-results/{id}', [App\Http\Controllers\AdminMbtiController::class, 'resultDetail'])->name('mbti.results.show');

    // Routes Kelola MBTI Types
    Route::resource('mbti-types', App\Http\Controllers\AdminMbtiTypeController::class);

    // Routes Hasil Test Body Fat (Hasil Test User)
    Route::get('/bodyfat-results', [App\Http\Controllers\AdminBodyFatController::class, 'index'])->name('bodyfat-results.index');
    Route::get('/bodyfat-results/{id}', [App\Http\Controllers\AdminBodyFatController::class, 'show'])->name('bodyfat-results.show');
    Route::delete('/bodyfat-results/{id}', [App\Http\Controllers\AdminBodyFatController::class, 'destroy'])->name('bodyfat-results.destroy');

    // Routes Period Tracker (Admin - Kelola Tips & Lihat Data User)
    Route::get('/period', [App\Http\Controllers\AdminPeriodController::class, 'index'])->name('period.index');
    Route::get('/period/user/{userId}', [App\Http\Controllers\AdminPeriodController::class, 'show'])->name('period.show');
    Route::get('/period/tips', [App\Http\Controllers\AdminPeriodController::class, 'tipsIndex'])->name('period.tips.index');
    Route::get('/period/tips/create', [App\Http\Controllers\AdminPeriodController::class, 'tipsCreate'])->name('period.tips.create');
    Route::post('/period/tips', [App\Http\Controllers\AdminPeriodController::class, 'tipsStore'])->name('period.tips.store');
    Route::get('/period/tips/{id}/edit', [App\Http\Controllers\AdminPeriodController::class, 'tipsEdit'])->name('period.tips.edit');
    Route::put('/period/tips/{id}', [App\Http\Controllers\AdminPeriodController::class, 'tipsUpdate'])->name('period.tips.update');
    Route::delete('/period/tips/{id}', [App\Http\Controllers\AdminPeriodController::class, 'tipsDestroy'])->name('period.tips.destroy');
    Route::post('/period/tips/{id}/toggle', [App\Http\Controllers\AdminPeriodController::class, 'tipsToggle'])->name('period.tips.toggle');

    // Routes SMTP Settings
    Route::get('/smtp-settings', [App\Http\Controllers\SmtpSettingsController::class, 'index'])->name('smtp.settings');
    Route::put('/smtp-settings', [App\Http\Controllers\SmtpSettingsController::class, 'update'])->name('smtp.update');
    Route::post('/smtp-settings/test', [App\Http\Controllers\SmtpSettingsController::class, 'testEmail'])->name('smtp.test');

    // Routes Contact Messages
    Route::get('/contact', [App\Http\Controllers\Admin\ContactController::class, 'index'])->name('contact.index');
    Route::get('/contact/{id}', [App\Http\Controllers\Admin\ContactController::class, 'show'])->name('contact.show');
    Route::post('/contact/{id}/reply', [App\Http\Controllers\Admin\ContactController::class, 'reply'])->name('contact.reply');
    Route::delete('/contact/{id}', [App\Http\Controllers\Admin\ContactController::class, 'destroy'])->name('contact.destroy');

});


Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');

    // Routes Profil
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
    Route::post('/profile/image', [App\Http\Controllers\ProfileController::class, 'updateImage'])->name('profile.image');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');

    // Routes Zodiac (untuk user yang sudah login)
    Route::get('/zodiac', [App\Http\Controllers\UserZodiacController::class, 'index'])->name('zodiac.index');
    Route::post('/zodiac/check-my', [App\Http\Controllers\UserZodiacController::class, 'checkMyZodiac'])->name('zodiac.check-my');
    Route::get('/zodiac/custom', [App\Http\Controllers\UserZodiacController::class, 'customForm'])->name('zodiac.custom');
    Route::post('/zodiac/check-custom', [App\Http\Controllers\UserZodiacController::class, 'checkCustomZodiac'])->name('zodiac.check-custom');
    Route::get('/zodiac/all', [App\Http\Controllers\UserZodiacController::class, 'all'])->name('zodiac.all');

    // Route MBTI(USER)
    Route::get('/mbti', [App\Http\Controllers\UserMBTIController::class, 'index'])->name('mbti.index');
    Route::post('/mbti/start', [App\Http\Controllers\UserMBTIController::class, 'startTest'])->name('mbti.start');
    Route::get('/mbti/test', [App\Http\Controllers\UserMBTIController::class, 'testForm'])->name('mbti.test');
    Route::post('/mbti/answer', [App\Http\Controllers\UserMBTIController::class, 'saveAnswer'])->name('mbti.answer');
    Route::get('/mbti/get-answers', [App\Http\Controllers\UserMBTIController::class, 'getAnswers'])->name('mbti.get-answers');
    Route::post('/mbti/finish', [App\Http\Controllers\UserMBTIController::class, 'finishTest'])->name('mbti.finish');
    Route::get('/mbti/result/{id}', [App\Http\Controllers\UserMBTIController::class, 'showResult'])->name('mbti.result');

    // Routes Riwayat
    Route::get('/history', [App\Http\Controllers\UserHistoryController::class, 'index'])->name('history.index');
    Route::get('/history/{id}', [App\Http\Controllers\UserHistoryController::class, 'show'])->name('history.show');

    // Routes Token Management
    Route::get('/token', [App\Http\Controllers\UserTokenController::class, 'index'])->name('token.index');

    // Routes Testimonial (User hanya bisa buat/edit satu testimonial)
    Route::get('/testimonial', [App\Http\Controllers\UserTestimonialController::class, 'index'])->name('testimonial.index');
    Route::post('/testimonial', [App\Http\Controllers\UserTestimonialController::class, 'store'])->name('testimonial.store');
    Route::delete('/testimonial', [App\Http\Controllers\UserTestimonialController::class, 'destroy'])->name('testimonial.destroy');

    // Routes Test Body Fat
    Route::get('/bodyfat', [App\Http\Controllers\UserBodyFatController::class, 'index'])->name('bodyfat.index');
    Route::post('/bodyfat', [App\Http\Controllers\UserBodyFatController::class, 'store'])->name('bodyfat.store');
    Route::get('/bodyfat/result/{id}', [App\Http\Controllers\UserBodyFatController::class, 'result'])->name('bodyfat.result');

    // Routes Period Tracker (User - Khusus Perempuan)
    Route::get('/period', [App\Http\Controllers\UserPeriodController::class, 'index'])->name('period.index');
    Route::get('/period/calendar', [App\Http\Controllers\UserPeriodController::class, 'calendar'])->name('period.calendar');
    Route::get('/period/create', [App\Http\Controllers\UserPeriodController::class, 'create'])->name('period.create');
    Route::post('/period', [App\Http\Controllers\UserPeriodController::class, 'store'])->name('period.store');
    Route::put('/period/{id}', [App\Http\Controllers\UserPeriodController::class, 'update'])->name('period.update');
    Route::get('/period/history', [App\Http\Controllers\UserPeriodController::class, 'history'])->name('period.history');
    Route::delete('/period/{id}', [App\Http\Controllers\UserPeriodController::class, 'destroy'])->name('period.destroy');

});

