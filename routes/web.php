<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SensitiveActionController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/jwt-demo', function () {
    return view('jwt-demo');
});

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::get('/mfa/verify', [AuthController::class, 'showMfaVerify']);
Route::post('/mfa/verify', [AuthController::class, 'verifyMfa'])->middleware('throttle:5,1');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

Route::middleware(['auth', 'nocache'])->group(function () {
    Route::get('/email/verify', function () {
        return view('verify-email');
    })->name('verification.notice');

    Route::post('/email/verify/local', function (Request $request) {
        $user = $request->user();

        if (!$user->hasVerifiedEmail()) {
            $user->forceFill([
                'email_verified_at' => now(),
            ])->save();
        }

        return redirect('/perfil')->with('success', 'Correo verificado correctamente.');
    })->name('verification.local');

    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();
        return redirect('/perfil')->with('success', 'Correo verificado correctamente.');
    })->middleware('signed')->name('verification.verify');

    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('success', 'Enlace reenviado.');
    })->middleware('throttle:6,1')->name('verification.send');

    Route::get('/perfil', function () {
        return view('perfil');
    });

    Route::post('/change-password', [SensitiveActionController::class, 'changePassword']);
});