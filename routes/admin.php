<?php

use App\Http\Controllers\Admin\InternalManagement\ClientController;
use App\Http\Controllers\Admin\InternalManagement\DashboardController as InternalManagementDashboardController;
use App\Http\Controllers\Admin\InternalManagement\ExpenseController;
use App\Http\Controllers\Admin\InternalManagement\FinancialCategoryController;
use App\Http\Controllers\Admin\InternalManagement\PaymentMethodController;
use App\Http\Controllers\Admin\InternalManagement\ReportsController;
use App\Http\Controllers\Admin\InternalManagement\RevenueController;
use App\Http\Controllers\Admin\InternalManagement\SupplierController;
use App\Http\Controllers\Admin\InternalManagement\TaskController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::prefix('internal-management')->name('internal-management.')->group(function () {
        Route::get('/', [InternalManagementDashboardController::class, 'index'])->name('dashboard');
        Route::get('/export', [InternalManagementDashboardController::class, 'export'])->name('dashboard.export');
        Route::resource('categories', FinancialCategoryController::class)->except('show');
        Route::resource('payment-methods', PaymentMethodController::class)->except('show');
        Route::resource('clients', ClientController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('tasks', TaskController::class);
        Route::resource('expenses', ExpenseController::class)->except('show');
        Route::resource('revenues', RevenueController::class)->except('show');
        Route::get('/expenses/export/excel', [ExpenseController::class, 'exportExcel'])->name('expenses.export.excel');
        Route::get('/expenses/export/print', [ExpenseController::class, 'print'])->name('expenses.print');
        Route::get('/revenues/export/excel', [RevenueController::class, 'exportExcel'])->name('revenues.export.excel');
        Route::get('/revenues/export/print', [RevenueController::class, 'print'])->name('revenues.print');
        Route::get('/reports', [ReportsController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportsController::class, 'export'])->name('reports.export');
        Route::get('/reports/export/excel', [ReportsController::class, 'exportExcel'])->name('reports.export.excel');
        Route::get('/reports/print', [ReportsController::class, 'print'])->name('reports.print');
    });

    Route::get('/home/seo', [AdminPageController::class, 'editHome'])->name('pages.edit-home');
    Route::put('/home/seo', [AdminPageController::class, 'updateHome'])->name('pages.update-home');

    Route::resource('pages', AdminPageController::class);
});
