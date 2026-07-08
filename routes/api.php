<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;

// Protected Routes Using Json Web token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    //Membership Route
    Route::get('membership', [MembershipController::class, 'index']);
    Route::post('membership', [MembershipController::class, 'store']);
    Route::put('membership/{id}', [MembershipController::class, 'update']);
    Route::delete('membership/{id}', [MembershipController::class, 'destroy']);

    //Members Route
    Route::get('members', [MemberController::class, 'index']);
    Route::post('members', [MemberController::class, 'store']);
    Route::put('members/{id}', [MemberController::class, 'update']);
    Route::delete('members/{id}', [MemberController::class, 'destroy']);

    //Invoice Route
    Route::get('invoices', [InvoiceController::class, 'index']);
    Route::get('invoicesGenerate', [InvoiceController::class, 'generateInvoices']);

    //Payment Route
    Route::post('paymentMember/{invoice_id}',[PaymentController::class, 'PaymentMember']);
});

Route::post('login', [AuthController::class, 'login']);
