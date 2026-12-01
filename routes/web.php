<?php

use App\Http\Controllers\AffiliateController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/affiliate/{product:slug}', [AffiliateController::class, 'redirect'])
    ->name('affiliate.redirect');

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
