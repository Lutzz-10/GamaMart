<?php

use App\Http\Controllers\AffiliateController;
use Illuminate\Support\Facades\Route;

require __DIR__.'/customer.php';

Route::get('/affiliate/{product:slug}', [AffiliateController::class, 'redirect'])
    ->name('affiliate.redirect');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
