<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResidentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Public Registration
Route::get('/register-warga', [ResidentController::class, 'createSelfRegistration'])->name('public.register');
Route::post('/register-warga', [ResidentController::class, 'storeSelfRegistration'])->name('public.register.store');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('residents', ResidentController::class);
    Route::get('/residents/files/{residentId}/{fileType}', [App\Http\Controllers\FileDownloadController::class, 'download'])->name('residents.files.download');
    Route::resource('letter-requests', App\Http\Controllers\LetterRequestController::class)->except(['create', 'store']);
    Route::post('/letter-requests/{letterRequest}/resend-email', [App\Http\Controllers\LetterRequestController::class, 'resendEmail'])->name('letter-requests.resend-email');
    Route::get('/letter-requests/{letterRequest}/print-image', [App\Http\Controllers\LetterRequestController::class, 'printImage'])->name('letter-requests.print-image');
    Route::resource('users', App\Http\Controllers\UserController::class);
});

// Public Letter Request
Route::get('/surat-pengantar', [App\Http\Controllers\LetterRequestController::class, 'create'])->name('public.letter-request');
Route::post('/surat-pengantar', [App\Http\Controllers\LetterRequestController::class, 'store'])->name('public.letter-request.store');

// Auth Routes
Route::get('/login', [App\Http\Controllers\Web\AuthWebController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Web\AuthWebController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Web\AuthWebController::class, 'logout'])->name('logout');

// require __DIR__.'/auth.php'; // Commented out as we are using custom auth routes
