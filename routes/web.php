<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SavingsGoalController;
use App\Http\Controllers\SavingsTransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authenticated application routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Savings goals
    Route::get('/tabungan', [SavingsGoalController::class, 'index'])->name('savings-goals.index');
    Route::get('/tabungan/tambah', [SavingsGoalController::class, 'create'])->name('savings-goals.create');
    Route::post('/tabungan', [SavingsGoalController::class, 'store'])->name('savings-goals.store');
    Route::get('/tabungan/{savingsGoal}', [SavingsGoalController::class, 'show'])
        ->whereNumber('savingsGoal')
        ->name('savings-goals.show');
    Route::get('/tabungan/{savingsGoal}/edit', [SavingsGoalController::class, 'edit'])
        ->whereNumber('savingsGoal')
        ->name('savings-goals.edit');
    Route::patch('/tabungan/{savingsGoal}', [SavingsGoalController::class, 'update'])
        ->whereNumber('savingsGoal')
        ->name('savings-goals.update');
    Route::delete('/tabungan/{savingsGoal}', [SavingsGoalController::class, 'destroy'])
        ->whereNumber('savingsGoal')
        ->name('savings-goals.destroy');
    Route::post('/tabungan/{savingsGoal}/batalkan', [SavingsGoalController::class, 'cancel'])
        ->whereNumber('savingsGoal')
        ->name('savings-goals.cancel');
    Route::post('/tabungan/{savingsGoal}/aktifkan', [SavingsGoalController::class, 'reactivate'])
        ->whereNumber('savingsGoal')
        ->name('savings-goals.reactivate');

    // Transactions
    Route::get('/transaksi', [SavingsTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transaksi/tambah', [SavingsTransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transaksi', [SavingsTransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transaksi/{savingsTransaction}', [SavingsTransactionController::class, 'show'])
        ->whereNumber('savingsTransaction')
        ->name('transactions.show');

    // Reports
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');

    // Profile & settings (Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Legacy URL redirects
|--------------------------------------------------------------------------
*/
Route::redirect('/target-tabungan', '/tabungan');
Route::redirect('/target-tabungan/tambah', '/tabungan/tambah');

require __DIR__.'/auth.php';
