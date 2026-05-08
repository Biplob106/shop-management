<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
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

// লগইন/লগআউট
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {

    Route::get('/', fn() => redirect()->route('dashboard'));

    // ড্যাশবোর্ড — সকলের জন্য
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // কাস্টমার — সকলের জন্য
    Route::resource('customers', CustomerController::class);

    // অর্ডার — সকলের জন্য
    Route::resource('orders', OrderController::class);
    Route::post('/orders/{order}/payment',  [OrderPaymentController::class, 'store'])->name('orders.add-payment');
    Route::delete('/order-payments/{orderPayment}', [OrderPaymentController::class, 'destroy'])->name('order-payments.destroy');

    // বিক্রয় — সকলের জন্য
    Route::resource('sales', SaleController::class);

    // খরচ — সকলের জন্য
    Route::resource('expenses', ExpenseController::class);

    // রিপোর্ট — সকলের জন্য
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/daily',   [ReportController::class, 'daily'])->name('daily');
        Route::get('/monthly', [ReportController::class, 'monthly'])->name('monthly');
    });

    // কর্মচারী ও পেরোল — শুধু super_admin ও admin
    Route::middleware('role:super_admin,admin')->group(function () {

        Route::resource('employees', EmployeeController::class);
        Route::get('/employees-due-list', [EmployeeController::class, 'dueList'])->name('employees.due-list');

        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/',                [AttendanceController::class, 'index'])->name('index');
            Route::post('/',               [AttendanceController::class, 'store'])->name('store');
            Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('salary')->name('salary.')->group(function () {
            Route::get('/',     [SalaryController::class, 'index'])->name('index');
            Route::post('/pay', [SalaryController::class, 'pay'])->name('pay');
        });
        Route::get('/salary/{employee}/history', [SalaryController::class, 'history'])->name('salary.history');
        Route::delete('/salary/transaction/{employeeTransaction}', [SalaryController::class, 'deleteTransaction'])->name('salary.delete-transaction');
        Route::get('/salary/transaction/{employeeTransaction}/edit', [SalaryController::class, 'editTransaction'])->name('salary.edit-transaction');
        Route::put('/salary/transaction/{employeeTransaction}', [SalaryController::class, 'updateTransaction'])->name('salary.update-transaction');

        Route::prefix('advance')->name('advance.')->group(function () {
            Route::get('/',  [AdvanceController::class, 'index'])->name('index');
            Route::post('/', [AdvanceController::class, 'store'])->name('store');
        });

        Route::prefix('employee-ledger')->name('employee-ledger.')->group(function () {
            Route::get('/',                    [EmployeeLedgerController::class, 'index'])->name('index');
            Route::post('/',                   [EmployeeLedgerController::class, 'store'])->name('store');
            Route::delete('/{employeeLedger}', [EmployeeLedgerController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('employee-transactions')->name('employee-transactions.')->group(function () {
            Route::get('/',                         [EmployeeTransactionController::class, 'index'])->name('index');
            Route::post('/',                        [EmployeeTransactionController::class, 'store'])->name('store');
            Route::delete('/{employeeTransaction}', [EmployeeTransactionController::class, 'destroy'])->name('destroy');
        });
    });

    // ব্যবহারকারী ব্যবস্থাপনা — শুধু super_admin
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});
