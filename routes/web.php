<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TaxRateController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'))
    ->name('home');

Route::get('pay/{invoice:number}', PaymentController::class)
    ->middleware('signed')
    ->name('payments.show');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::inertia('documents', 'documents/Index')->name('documents.index');

    Route::resource('expenses', ExpenseController::class)->except(['show']);
    Route::get('expenses/{expense}/receipt', [ExpenseController::class, 'downloadReceipt'])->name('expenses.receipt');

    Route::resource('expense-categories', ExpenseCategoryController::class)
        ->parameters(['expense-categories' => 'expenseCategory'])
        ->except(['show']);

    Route::resource('invoices', InvoiceController::class);
    Route::patch('invoices/{invoice}/progress', [InvoiceController::class, 'updateProgress'])
        ->name('invoices.progress');
    Route::get('invoices/{invoice}/model', [InvoiceController::class, 'downloadModel'])->name('invoices.model');
    Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');

    Route::resource('customers', CustomerController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);

    Route::resource('categories', ProductCategoryController::class)->except(['show']);
    Route::resource('units', UnitController::class)->except(['show']);
    Route::resource('tax-rates', TaxRateController::class)
        ->parameters(['tax-rates' => 'taxRate'])
        ->except(['show']);
});

require __DIR__.'/settings.php';
