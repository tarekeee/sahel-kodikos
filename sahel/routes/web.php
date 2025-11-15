<?php

use App\Http\Controllers\SalesController;
use Illuminate\Support\Facades\Route;

// Route::post('/imports/upload', [ImportController::class, 'upload']);
// Route::get('/imports/{id}/structure', [ImportController::class, 'structure']);
// Route::post('/imports/{id}/confirm-structure', [ImportController::class, 'confirm']);
// Route::post('/imports/{id}/process', [ImportController::class, 'process']);
// Route::get('/imports/{id}/status', [ImportController::class, 'status']);
// Route::post('/imports/{id}/finalize', [ImportController::class, 'finalize']);

Route::get('/operations/summary', [SalesController::class, 'summary']);


/* CLIENTS */
// Route::apiResource('clients', ClientController::class);


// /* EMPLOYERS */
// Route::apiResource('employers', EmployerController::class);


// /* NEIGHBORHOODS */
// Route::apiResource('neighborhoods', NeighborhoodController::class)->only(['index','store']);


// /* RISK */
// Route::post('/clients/{id}/risk/score', [RiskController::class, 'score']);
// Route::post('/risk/batch-score', [RiskController::class, 'batch']);
// Route::get('/clients/{id}/risk', [RiskController::class, 'show']);


// /* ANALYTICS */
// Route::get('/analytics/overview', [AnalyticsController::class, 'overview']);
// Route::get('/analytics/risks', [AnalyticsController::class, 'risks']);
// Route::get('/analytics/neighborhoods', [AnalyticsController::class, 'neighborhoods']);
// Route::get('/analytics/employers', [AnalyticsController::class, 'employers']);
// Route::get('/analytics/export', [AnalyticsController::class, 'export']);