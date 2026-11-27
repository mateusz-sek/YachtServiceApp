<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiEstimateController;

Route::post('/repairs/ai-estimate', [AiEstimateController::class, 'estimate'])
    ->name('repairs.ai.estimate');
