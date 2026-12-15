<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentIntegrationController;
use App\Http\Controllers\PartnerWebhookController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/students/import', [StudentIntegrationController::class, 'store']);
Route::post('/partner/webhook', [PartnerWebhookController::class, 'store']);
