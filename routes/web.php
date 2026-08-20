<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Reports\CertificatesReportController;
use App\Http\Controllers\Reports\DailyMovementsReportController;
use App\Http\Controllers\Reports\ExpensesReportController;
use App\Http\Controllers\Reports\ReportsHubController;
use App\Http\Controllers\Reports\SalesReportController;
use App\Http\Controllers\Reports\WeaponsReportController;
use App\Http\Controllers\TraderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WeaponController;
use App\Http\Controllers\WeaponTypeController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::post('weapon-types', [WeaponTypeController::class, 'store'])->name('weapon-types.store');

    Route::get('weapons/search', [CertificateController::class, 'searchWeapons'])->name('weapons.search');
    Route::get('weapons/makes/search', [WeaponController::class, 'searchMakes'])->name('weapons.makes.search');
    Route::resource('weapons', WeaponController::class)->whereNumber('weapon');

    Route::get('traders/search', [InvoiceController::class, 'searchTraders'])->name('traders.search');
    Route::resource('traders', TraderController::class)->whereNumber('trader');

    Route::get('customers/search', [InvoiceController::class, 'searchCustomers'])->name('customers.search');
    Route::resource('customers', CustomerController::class)->whereNumber('customer');

    Route::get('certificates/expiring', [CertificateController::class, 'expiring'])->name('certificates.expiring');
    Route::resource('certificates', CertificateController::class);

    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('reminders', fn () => Inertia::render('Reminders/Index'))->name('reminders.index');

    Route::post('invoices/{invoice}/confirm', [InvoiceController::class, 'confirm'])->name('invoices.confirm');
    Route::post('invoices/{invoice}/archive', [InvoiceController::class, 'archive'])->name('invoices.archive');
    Route::get('invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
    Route::resource('invoices', InvoiceController::class);

    Route::resource('expenses', ExpenseController::class)->except(['show']);

    Route::get('reports', ReportsHubController::class)->name('reports.index');
    Route::get('reports/weapons', [WeaponsReportController::class, 'index'])->name('reports.weapons.index');
    Route::get('reports/sales', [SalesReportController::class, 'index'])->name('reports.sales.index');
    Route::get('reports/expenses', [ExpensesReportController::class, 'index'])->name('reports.expenses.index');
    Route::get('reports/certificates', [CertificatesReportController::class, 'index'])->name('reports.certificates.index');
    Route::get('reports/daily-movements', [DailyMovementsReportController::class, 'index'])->name('reports.daily-movements.index');

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('audit', [AuditController::class, 'index'])->name('audit.index');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
