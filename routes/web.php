<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VerificationIdController;
use App\Http\Controllers\RecipientController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/pre-registration', [AuthController::class, 'showPreRegistration'])->name('pre-registration');
Route::post('/pre-registration', [AuthController::class, 'preRegistration']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Email verification routes
Route::get('/email/verify', function () {
    return view('auth.verify');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (Illuminate\Foundation\Auth\EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/dashboard')->with('success', 'Email verified successfully!');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('success', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// Custom verification routes (accessible to all authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/verify', [AuthController::class, 'showVerification'])->name('verify.show');
    Route::post('/verify', [AuthController::class, 'verifyCode'])->name('verify.code');
    Route::post('/resend-verification', [AuthController::class, 'resendVerification'])->name('verification.resend');

    // Dashboard accessible to all authenticated users (with verification notice)
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
});

// Test route for email functionality (remove in production)
Route::get('/test-email', function () {
    try {
        Mail::raw('This is a test email from AppMail system.', function($message) {
            $message->to('mohamedcharrabi64@gmail.com')
                    ->subject('Test Email from AppMail')
                    ->from('donnielamkin@gmail.com', 'AppMail System');
        });
        return 'Test email sent successfully!';
    } catch (\Exception $e) {
        return 'Email test failed: ' . $e->getMessage();
    }
})->name('test.email');

// Protected routes (require authentication and verification)
Route::middleware(['auth', 'verified'])->group(function () {
    // Campaign routes
    Route::resource('campaigns', CampaignController::class);
    Route::post('campaigns/{id}/send', [CampaignController::class, 'sendCampaign'])->name('campaigns.send');

    // Recipient routes
    Route::resource('recipients', RecipientController::class);

    // Verification ID management routes
    Route::resource('verification-ids', VerificationIdController::class);
    Route::post('verification-ids/generate', [VerificationIdController::class, 'generate'])->name('verification-ids.generate');
});
