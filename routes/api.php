<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\EvaluationController;

Route::prefix('evaluations')->group(function () {
    Route::post('/',        [EvaluationController::class, 'store']);   
    Route::get('/',         [EvaluationController::class, 'index']);   
    Route::get('/stats',    [EvaluationController::class, 'stats']);   
    Route::get('/{id}',     [EvaluationController::class, 'show']);    
    Route::put('/{id}',     [EvaluationController::class, 'update']);  
    Route::delete('/{id}',  [EvaluationController::class, 'destroy']);
});