<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\AdvanceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderPaymentController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EmployeeLedgerController;
use App\Http\Controllers\EmployeeTransactionController;

Route::get('/', fn() => redirect()->route('dashboard'));

// ড্যাশবোর্ড
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// কর্মচারী
Route::resource('employees', EmployeeController::class);
Route::get('/employees-due-list', [EmployeeController::class, 'dueList'])->name('employees.due-list');

// হাজিরা
Route::prefix('attendance')->name('attendance.')->group(function () {
    Route::get('/',                [AttendanceController::class, 'index'])->name('index');
    Route::post('/',               [AttendanceController::class, 'store'])->name('store');
    Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])->name('destroy');
});

// বেতন
Route::prefix('salary')->name('salary.')->group(function () {
    Route::get('/',     [SalaryController::class, 'index'])->name('index');
    Route::post('/pay', [SalaryController::class, 'pay'])->name('pay');
});

// অগ্রিম / টিফিন
Route::prefix('advance')->name('advance.')->group(function () {
    Route::get('/',  [AdvanceController::class, 'index'])->name('index');
    Route::post('/', [AdvanceController::class, 'store'])->name('store');
});

// কর্মচারী লেজার
Route::prefix('employee-ledger')->name('employee-ledger.')->group(function () {
    Route::get('/',                        [EmployeeLedgerController::class, 'index'])->name('index');
    Route::post('/',                       [EmployeeLedgerController::class, 'store'])->name('store');
    Route::delete('/{employeeLedger}',     [EmployeeLedgerController::class, 'destroy'])->name('destroy');
});

// কর্মচারী ট্রানজেকশন
Route::prefix('employee-transactions')->name('employee-transactions.')->group(function () {
    Route::get('/',                              [EmployeeTransactionController::class, 'index'])->name('index');
    Route::post('/',                             [EmployeeTransactionController::class, 'store'])->name('store');
    Route::delete('/{employeeTransaction}',      [EmployeeTransactionController::class, 'destroy'])->name('destroy');
});

// কাস্টমার
Route::resource('customers', CustomerController::class);

// অর্ডার
Route::resource('orders', OrderController::class);
Route::post('/orders/{order}/payment',  [OrderPaymentController::class, 'store'])->name('orders.add-payment');
Route::delete('/order-payments/{orderPayment}', [OrderPaymentController::class, 'destroy'])->name('order-payments.destroy');

// বিক্রয়
Route::resource('sales', SaleController::class);

// খরচ
Route::resource('expenses', ExpenseController::class);

// রিপোর্ট
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/daily',   [ReportController::class, 'daily'])->name('daily');
    Route::get('/monthly', [ReportController::class, 'monthly'])->name('monthly');
});

Route::get('/salary/{employee}/history', [SalaryController::class, 'history'])->name('salary.history');
Route::delete('/salary/transaction/{employeeTransaction}', [SalaryController::class, 'deleteTransaction'])->name('salary.delete-transaction');
Route::get('/salary/transaction/{employeeTransaction}/edit', [SalaryController::class, 'editTransaction'])->name('salary.edit-transaction');
Route::put('/salary/transaction/{employeeTransaction}', [SalaryController::class, 'updateTransaction'])->name('salary.update-transaction');
