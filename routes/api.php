<?php

use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\PropertyController;
use Illuminate\Support\Facades\Route;

Route::post('/properties', [PropertyController::class, 'store']);

Route::post('/properties/{property}/expenses', [ExpenseController::class, 'store']);
Route::get('/properties/{property}/expenses/summary', [ExpenseController::class, 'annualSummary']);