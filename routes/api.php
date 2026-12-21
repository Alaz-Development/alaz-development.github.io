<?php

use App\Http\Controllers\Api\ReferralApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1/referrals')
    ->middleware('throttle:60,1')
    ->group(function (): void {
        Route::get('/validate', [ReferralApiController::class, 'validateCode'])->name('api.referrals.validate');
        Route::get('/me', [ReferralApiController::class, 'me'])->name('api.referrals.me');
    });
