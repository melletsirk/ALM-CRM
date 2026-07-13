<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\OperationController;
use App\Http\Controllers\Api\QuotationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — ALM Logistic CRM
|--------------------------------------------------------------------------
*/

// ── Salud del API (público) ──────────────────────────────────────────────
Route::get('/ping', fn () => response()->json(['status' => 'ok', 'app' => config('app.name')]));

// ── Autenticación (pública) ──────────────────────────────────────────────
Route::post('/login', [AuthController::class, 'login']);

// ── Rutas protegidas por Sanctum ─────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Leads (CRUD completo)
    Route::apiResource('leads', LeadController::class);

    // Clientes (CRUD completo)
    Route::apiResource('clients', ClientController::class);

    // Cotizaciones (CRUD completo)
    Route::apiResource('quotations', QuotationController::class);

    // Operaciones (solo lectura + actualización; se crean vía cotización aprobada)
    Route::get('/operations',       [OperationController::class, 'index']);
    Route::get('/operations/{operation}',    [OperationController::class, 'show']);
    Route::put('/operations/{operation}',    [OperationController::class, 'update']);
    Route::patch('/operations/{operation}',  [OperationController::class, 'update']);

    // Documentos (anidados bajo operación)
    Route::post('/operations/{operation}/documents',             [DocumentController::class, 'store']);
    Route::delete('/operations/{operation}/documents/{document}',[DocumentController::class, 'destroy']);

    // Facturas
    Route::get('/invoices',           [InvoiceController::class, 'index']);
    Route::get('/invoices/{invoice}', [InvoiceController::class, 'show']);
    Route::put('/invoices/{invoice}', [InvoiceController::class, 'update']);
    Route::patch('/invoices/{invoice}', [InvoiceController::class, 'update']);
});
