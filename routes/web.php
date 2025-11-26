<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\SpinController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\DepositController;
use App\Http\Controllers\WithdrawalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminDepositController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminWithdrawalController;

// -----------------------------
// Auth Routes (Login / Signup / Logout)
// -----------------------------
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login.show');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// -----------------------------
// Home / Spin (public)
// -----------------------------
Route::get('/',      [SpinController::class, 'index'])->name('home');
Route::get('/spin',  [SpinController::class, 'index'])->name('spin.index');
Route::post('/spin', [SpinController::class, 'spin'])->name('spin.action');

// -----------------------------
// Authenticated User Routes
// -----------------------------
Route::middleware('auth')->group(function () {

    // ---- Wallet / Deposit / Withdraw ----
    Route::get('/wallet',           [WalletController::class, 'index'])->name('wallet.index');
    Route::get('/wallet/history',   [WalletController::class, 'history'])->name('wallet.history');

    // Deposit
    Route::get('/deposit',          [DepositController::class, 'index'])->name('deposit.index');
    Route::post('/deposit',         [DepositController::class, 'store'])->name('deposit.store');

    // Withdraw
    Route::get('/withdraw',         [WithdrawalController::class, 'index'])->name('withdraw.index');
    Route::post('/withdraw',        [WithdrawalController::class, 'store'])->name('withdraw.store');

    // ---- Admin Dashboard ----
    Route::get('/admin',            [AdminController::class, 'index'])->name('admin.dashboard');

    // Admin: Users
    Route::get('/admin/users',      [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

    // Admin: Deposits
    Route::get('/admin/deposits',                    [AdminDepositController::class, 'index'])->name('admin.deposits.index');
    Route::post('/admin/deposits/{deposit}/approve', [AdminDepositController::class, 'approve'])->name('admin.deposits.approve');
    Route::post('/admin/deposits/{deposit}/reject',  [AdminDepositController::class, 'reject'])->name('admin.deposits.reject');

    // Admin: Withdrawals
    Route::get('/admin/withdrawals',                          [AdminWithdrawalController::class, 'index'])->name('admin.withdrawals.index');
    Route::post('/admin/withdrawals/{withdrawal}/approve',    [AdminWithdrawalController::class, 'approve'])->name('admin.withdrawals.approve');
    Route::post('/admin/withdrawals/{withdrawal}/reject',     [AdminWithdrawalController::class, 'reject'])->name('admin.withdrawals.reject');

    // Admin: Game Settings  ✅ ঠিক নাম
    Route::get('/admin/game-settings',  [AdminController::class, 'gameSettings'])
        ->name('admin.game-settings');

    Route::post('/admin/game-settings', [AdminController::class, 'updateSettings'])
        ->name('admin.game-settings.update');
});

// যদি auth.php থাকে (Laravel Breeze/Jetstream ইত্যাদি)
if (file_exists(__DIR__ . '/auth.php')) {
    require __DIR__ . '/auth.php';
}

// --- FIX: Admin game settings routes (do not remove) ---
Route::middleware('auth')->group(function () {
    Route::get('/admin/game-settings',
        [\App\Http\Controllers\AdminController::class, 'gameSettings'])
        ->name('admin.settings');

    Route::post('/admin/game-settings',
        [\App\Http\Controllers\AdminController::class, 'updateSettings'])
        ->name('admin.settings.update');
});
