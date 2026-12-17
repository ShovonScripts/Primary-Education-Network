<?php

use App\Http\Controllers\Api\HealthCheckController;
use App\Http\Resources\V1\UserResource;
use App\Models\District;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Health Check
|--------------------------------------------------------------------------
*/

Route::get('/health', HealthCheckController::class)
    ->middleware('throttle:30,1')
    ->name('api.health');
Route::get('/health/storage', [HealthCheckController::class, 'storageDetails'])
    ->middleware(['auth:sanctum', 'throttle:30,1'])
    ->name('api.health.storage');

/*
|--------------------------------------------------------------------------
| Geo-location (no auth — used by registration forms)
|--------------------------------------------------------------------------
*/

Route::middleware('throttle:60,1')->group(function () {
    Route::get('/divisions', fn () => Cache::remember(
        'geo:divisions',
        now()->addDay(),
        fn () => Division::select('id', 'name_bn as name', 'slug')->orderBy('name_bn')->get()
    ));
    Route::get('/divisions/{division}/districts', fn (Division $division) => Cache::remember(
        "geo:division:{$division->id}:districts",
        now()->addDay(),
        fn () => $division->districts()->select('id', 'name_bn as name')->orderBy('name_bn')->get()
    ));
    Route::get('/districts/{district}/upazilas', fn (District $district) => Cache::remember(
        "geo:district:{$district->id}:upazilas",
        now()->addDay(),
        fn () => $district->upazilas()->select('id', 'name_bn as name')->orderBy('name_bn')->get()
    ));
});

/*
|--------------------------------------------------------------------------
| API V1 — Sanctum protected
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::get('/user', fn (Request $request) => new UserResource($request->user()));
});
