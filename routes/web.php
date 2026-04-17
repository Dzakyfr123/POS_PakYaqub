<?php
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CashierController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('cashier.index'));

Route::resource('products', ProductController::class)
     ->except(['show']);

Route::get('/cashier', [CashierController::class, 'index'])
     ->name('cashier.index');

Route::get('/transactions', [TransactionController::class, 'index'])
     ->name('transactions.index');
Route::get('/transactions/{transaction}', [TransactionController::class, 'show'])
     ->name('transactions.show');
Route::post('/transactions', [TransactionController::class, 'store'])
     ->name('transactions.store');