<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\customersController;
use App\Http\Controllers\integrationsController;
use App\Http\Controllers\ordersController;
use App\Http\Controllers\productsController;
use App\Http\Controllers\reportsController;
use App\Http\Controllers\savedReportsController;
use App\Http\Controllers\settingsController;
use App\Http\Controllers\signOutController;
use App\Http\Controllers\socialEngController;
use App\Http\Controllers\yearEndSaleController;

Route::get('/', function () {return view('welcome');})->name('welcome');
Route::get('/customers', [App\Http\Controllers\customersController::class, 'render'])->name('customers');
Route::get('/current-month', [App\Http\Controllers\currentMonthController::class, 'render'])->name('currentmonth');
Route::get('/integrations', [App\Http\Controllers\integrationsController::class, 'render'])->name('integrations');
Route::get('/last-quarter', [App\Http\Controllers\lastQuarterController::class, 'render'])->name('lastquarter');
Route::get('/orders', [App\Http\Controllers\ordersController::class, 'render'])->name('orders');
Route::get('/products', [App\Http\Controllers\productsController::class, 'render'])->name('products');
Route::get('/reports', [App\Http\Controllers\reportsController::class, 'render'])->name('reports');
Route::get('/saved-reports', [App\Http\Controllers\savedReportsController::class, 'render'])->name('savedreports');
Route::get('/settings', [App\Http\Controllers\settingsController::class, 'render'])->name('settings');
Route::get('/sign-out', [App\Http\Controllers\signOutController::class, 'render'])->name('signout');
Route::get('/social-engagement', [App\Http\Controllers\socialEngController::class, 'render'])->name('socialeng');
Route::get('/year-end-sale', [App\Http\Controllers\yearEndSaleController::class, 'render'])->name('yearendsale');


