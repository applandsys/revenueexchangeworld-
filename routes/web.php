<?php

use App\Http\Controllers\AdTagController;
use App\Http\Controllers\EarningController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\ManageSiteController;
use App\Http\Controllers\PaymentDetailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/manage-publishers', [PublisherController::class, 'index'])
        ->name('manage.publishers');

    Route::post('/manage-publishers', [PublisherController::class, 'store'])
        ->name('manage.publishers.store');

    Route::put('/manage-publishers/{publisher}', [PublisherController::class, 'update'])
        ->name('manage.publishers.update');

    Route::get('/manage-sites', [ManageSiteController::class, 'index'])
        ->name('manage.sites');

    Route::get('/ad-tags', [AdTagController::class, 'index'])
        ->name('ad.tags');

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/export', [ReportController::class, 'export'])
        ->name('reports.export');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'updateAccount'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

    Route::get('/earnings', [EarningController::class, 'index'])
        ->name('earnings.index');

    Route::post('/earnings/generate', [EarningController::class, 'generate'])
        ->name('earnings.generate');

    Route::get('/payment-details', [PaymentDetailController::class, 'index'])
        ->name('payment.details');

    Route::get('/invoices/create', [InvoiceController::class, 'create'])
        ->name('invoices.create');

    Route::post('/invoices', [InvoiceController::class, 'store'])
        ->name('store.invoice');

    Route::get('/invoices', [InvoiceController::class, 'index'])
        ->name('invoices.index');

    Route::get('/invoices/{id}/pdf', [InvoiceController::class, 'pdf'])
        ->name('invoices.pdf');

    Route::get('/invoices/{invoice}/download', [InvoiceController::class, 'download'])
        ->name('invoices.download');

    Route::get('/manager-profile', [ManagerController::class, 'index'])
        ->name('manage.profile');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

Route::get('/qr-code', [QrCodeController::class, 'generate'])->name('qr.generate');
