<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SecurityMonitorController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\TwoFactorSetupController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/security-status', [
    SecurityMonitorController::class,
    'status'
])->name('security.status');

Route::get('/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Authenticated user routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 2FA Setup Routes
    Route::get('/two-factor/setup', [TwoFactorSetupController::class, 'index'])->name('two-factor.setup');
    Route::post('/two-factor/setup/enable', [TwoFactorSetupController::class, 'enable'])->name('two-factor.setup.enable');
    Route::post('/two-factor/setup/disable', [TwoFactorSetupController::class, 'disable'])->name('two-factor.setup.disable');
    Route::post('/two-factor/setup/test', [TwoFactorSetupController::class, 'sendTest'])->name('two-factor.setup.test');
});

/*
|--------------------------------------------------------------------------
| Pending two-factor authentication routes
|--------------------------------------------------------------------------
|
| IMPORTANT:
| These routes must NOT use the auth middleware because the user has
| deliberately not been authenticated yet.
|
*/

Route::get('/two-factor', [TwoFactorController::class, 'show'])->name('two-factor.show');
Route::post('/two-factor/send', [TwoFactorController::class, 'send'])->name('two-factor.send');
Route::post('/two-factor/verify', [TwoFactorController::class, 'verify'])->name('two-factor.verify');

require __DIR__.'/auth.php';