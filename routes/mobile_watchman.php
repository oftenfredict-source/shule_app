<?php

use App\Http\Controllers\Api\WatchmanMobileApiController;
use Illuminate\Support\Facades\Route;

/*
| Watchman mobile app (Bearer token). Mirrors /watchman/visitors on the website.
| Hand-off: docs/WATCHMAN_MOBILE_API.md
*/

Route::get('/profile', [WatchmanMobileApiController::class, 'profile'])->name('api.v1.watchman.profile');
Route::get('/visitors', [WatchmanMobileApiController::class, 'hub'])->name('api.v1.watchman.visitors');
Route::get('/visitors/today', [WatchmanMobileApiController::class, 'today'])->name('api.v1.watchman.visitors.today');
Route::get('/visitors/offices', [WatchmanMobileApiController::class, 'offices'])->name('api.v1.watchman.visitors.offices');
Route::get('/visitors/hosts', [WatchmanMobileApiController::class, 'hosts'])->name('api.v1.watchman.visitors.hosts');
Route::get('/visitors/search', [WatchmanMobileApiController::class, 'search'])->name('api.v1.watchman.visitors.search');
Route::post('/visitors', [WatchmanMobileApiController::class, 'store'])->name('api.v1.watchman.visitors.store');
Route::post('/visitors/sign-in', [WatchmanMobileApiController::class, 'signIn'])->name('api.v1.watchman.visitors.sign_in');
Route::post('/visitors/sign-out', [WatchmanMobileApiController::class, 'signOut'])->name('api.v1.watchman.visitors.sign_out');

// Transport boarding (PASS scan → board / alight)
Route::get('/transport/boarding', [WatchmanMobileApiController::class, 'transportBoardingHub'])->name('api.v1.watchman.transport.boarding');
Route::get('/transport/boarding/today', [WatchmanMobileApiController::class, 'transportBoardingToday'])->name('api.v1.watchman.transport.boarding.today');
Route::get('/transport/boarding/vehicles', [WatchmanMobileApiController::class, 'transportVehicles'])->name('api.v1.watchman.transport.vehicles');
Route::post('/transport/boarding/scan', [WatchmanMobileApiController::class, 'transportBoardingScan'])->name('api.v1.watchman.transport.boarding.scan');
Route::get('/transport/boarding/on-bus', [WatchmanMobileApiController::class, 'transportOnBus'])->name('api.v1.watchman.transport.on_bus');
Route::get('/transport/boarding/live', [WatchmanMobileApiController::class, 'transportLive'])->name('api.v1.watchman.transport.live');
Route::post('/transport/boarding/location', [WatchmanMobileApiController::class, 'transportLocationPing'])->name('api.v1.watchman.transport.location');
