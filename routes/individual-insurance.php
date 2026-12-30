<?php

// Load from routes/web.php:   require __DIR__ . '/individual-insurance.php';
// (must run inside the "web" middleware group: sessions + CSRF are required)

use App\Http\Controllers\Individual\CheckoutController;
use App\Http\Controllers\Individual\NationalIdInquiryController;
use App\Http\Controllers\Individual\OrderController;
use App\Http\Controllers\Individual\ShebaInquiryController;
use App\Http\Controllers\IndividualInsuranceController;
use App\Http\Controllers\OtpController;
use Illuminate\Support\Facades\Route;

Route::get('/individual-insurance', [IndividualInsuranceController::class, 'index'])->name('individual.index');
Route::get('/individual-insurance/catalog.json', [IndividualInsuranceController::class, 'catalog'])->name('individual.catalog');

// Step 0 — OTP login
Route::post('/individual-insurance/otp/send', [OtpController::class, 'send'])->middleware('throttle:10,1')->name('individual.otp.send');
Route::post('/individual-insurance/otp/verify', [OtpController::class, 'verify'])->middleware('throttle:20,1')->name('individual.otp.verify');

// Step 2 — civil-registry inquiry (national ID + birth date)
Route::post('/individual-insurance/inquiry/nid', NationalIdInquiryController::class)->middleware('throttle:6,1')->name('individual.inquiry.nid');

// Step 2 — Sheba ownership check (Central Bank, via the government gateway)
Route::post('/individual-insurance/inquiry/sheba', ShebaInquiryController::class)->middleware('throttle:10,1')->name('individual.inquiry.sheba');

// Steps 1–3 — order, insured details, health self-declaration
Route::post('/individual-insurance/orders', [OrderController::class, 'store'])->middleware('throttle:30,1')->name('individual.orders.store');
Route::put('/individual-insurance/orders/{code}/insured', [OrderController::class, 'insured'])->middleware('throttle:30,1')->name('individual.orders.insured');
Route::post('/individual-insurance/orders/{code}/health', [OrderController::class, 'health'])->middleware('throttle:30,1')->name('individual.orders.health');

// Step 4 — contract confirmation
Route::post('/individual-insurance/orders/{code}/contract', [CheckoutController::class, 'contract'])->middleware('throttle:30,1')->name('individual.orders.contract');
