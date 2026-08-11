<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
Route::get('/payments', [PaymentController::class, 'showPayments'])->name('payments.index');
Route::post('/payment/order', [PaymentController::class, 'createOrder'])->name('payment.order');
Route::post('/payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
Route::post('/payment/refund', [PaymentController::class, 'refundPayment'])->name('payment.refund');
Route::get('/payments/filter', [PaymentController::class, 'filter'])->name('payments.filter');
Route::get('/payments/export', [PaymentController::class, 'export'])->name('payments.export');

// Webhook: no auth/tenant middleware — must be excluded from CSRF (see below).
Route::post('/webhook', [PaymentController::class, 'handleWebhook'])->name('webhook.handle');