<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\NoteController;
use Pest\ArchPresets\Custom;

Route::get('/', function () {
    return view('welcome');
})->name('home');



Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('/dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/cache-clear', [DashboardController::class, 'cacheClear'])->name('cache-clear');

        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('sales', SaleController::class)->except(['show']);
        Route::get('/sales/trash', [SaleController::class, 'trash'])->name('sales.trash');
        Route::post('/sales/restore', [SaleController::class, 'restoreAll'])->name('sales.restoreAll');
        Route::post('/sales/{sale}/restore', [SaleController::class, 'restore'])->name('sales.restore');
        Route::delete('/sales/{sale}/force-delete', [SaleController::class, 'forceDelete'])->name('sales.force-delete');


        Route::resource('customers', CustomerController::class)->except(['show']);
        Route::resource('notes', NoteController::class)->only(['store', 'update']);

    });


});

require __DIR__.'/auth.php';
