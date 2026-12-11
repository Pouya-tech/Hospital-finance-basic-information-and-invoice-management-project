<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\SpecialtyController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\InsuranceController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\AdmissionController;
use App\Http\Controllers\Admin\PatientInvoiceController;
use App\Http\Controllers\Admin\DoctorInvoiceController;


Route::middleware('guest')->as('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});


Route::middleware('auth')->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');
    Route::resource('specialties', SpecialtyController::class);

    Route::resource('doctors', DoctorController::class)->except(['show']);

    Route::resource('patients', PatientController::class)->except(['show']);

    Route::resource('insurances', InsuranceController::class)
        ->except(['show']);

    Route::resource('services', ServiceController::class)->except(['show']);

    Route::resource('admissions', AdmissionController::class);

    Route::patch('admissions/{admission}/discharge', [AdmissionController::class, 'discharge'])
        ->name('admissions.discharge');

    Route::patch('admissions/{admission}/reopen', [AdmissionController::class, 'reopen'])
        ->name('admissions.reopen');

    Route::post('admissions/{admission}/services', [AdmissionController::class, 'storeService'])
        ->name('admissions.services.store');

    Route::delete('admissions/{admission}/services/{admissionService}', [AdmissionController::class, 'destroyService'])
        ->name('admissions.services.destroy');

    Route::post('admissions/{admission}/surgeries', [AdmissionController::class, 'storeSurgery'])
        ->name('admissions.surgeries.store');

    Route::delete('surgeries/{surgery}', [AdmissionController::class, 'destroySurgery'])
        ->name('surgeries.destroy');


    Route::post('surgeries/{surgery}/doctors', [AdmissionController::class, 'storeSurgeryDoctor'])
        ->name('surgeries.doctors.store');

    Route::delete('surgeries/{surgery}/doctors/{surgeryDoctor}', [AdmissionController::class, 'destroySurgeryDoctor'])
        ->name('surgeries.doctors.destroy');

    // صدور صورتحساب برای یک پرونده
    Route::post('admissions/{admission}/invoice', [PatientInvoiceController::class, 'store'])
        ->name('admissions.invoice.store');

    // مشاهده جزئیات صورتحساب
    Route::get('invoices/{invoice}', [PatientInvoiceController::class, 'show'])
        ->name('invoices.show');

    Route::post('invoices/{invoice}/payments', [PatientInvoiceController::class, 'storePayment'])
        ->name('invoices.payments.store');

    Route::get('invoices', [PatientInvoiceController::class, 'index'])->name('invoices.index');

    // صورتحساب پزشکان
    Route::prefix('doctor-invoices')->name('doctor-invoices.')->group(function () {
        Route::get('/', [DoctorInvoiceController::class, 'index'])->name('index');
        Route::get('/create', [DoctorInvoiceController::class, 'create'])->name('create');
        Route::post('/', [DoctorInvoiceController::class, 'store'])->name('store');
        Route::get('/{doctorInvoice}', [DoctorInvoiceController::class, 'show'])->name('show');

        Route::post('/{doctorInvoice}/payments', [DoctorInvoiceController::class, 'storePayment'])
            ->name('payments.store');
    });
});