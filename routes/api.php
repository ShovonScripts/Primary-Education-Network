<?php

use App\Http\Controllers\Api\HealthCheckController;
use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Health Check (no auth)
|--------------------------------------------------------------------------
*/

Route::get('/health', HealthCheckController::class)->name('api.health');
Route::get('/health/storage', [HealthCheckController::class, 'storageDetails'])->name('api.health.storage');

/*
|--------------------------------------------------------------------------
| Geo-location (no auth — used by registration forms)
|--------------------------------------------------------------------------
*/

Route::get('/divisions', fn () => Division::select('id', 'name_bn as name', 'slug')->orderBy('name_bn')->get());
Route::get('/divisions/{division}/districts', fn (Division $division) => $division->districts()->select('id', 'name_bn as name')->orderBy('name_bn')->get());
Route::get('/districts/{district}/upazilas', fn (District $district) => $district->upazilas()->select('id', 'name_bn as name')->orderBy('name_bn')->get());

/*
|--------------------------------------------------------------------------
| API V1 — Sanctum protected
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::get('/user', fn (\Illuminate\Http\Request $request) => new \App\Http\Resources\V1\UserResource($request->user()));
});
