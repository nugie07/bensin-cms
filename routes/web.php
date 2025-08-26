<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderReviewController;
use App\Http\Controllers\OrderManagerController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\ProductSettingsController;
use App\Http\Controllers\CustomerDatabaseController;
use App\Http\Controllers\ReferralInfoController;
use App\Http\Controllers\ReportingController;
use App\Http\Controllers\CmsUserManagerController;
use App\Http\Controllers\DriverManagerController;
use App\Http\Controllers\UtilitiesController;
use App\Http\Controllers\OrderReconciliationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('/')->group(function () {
    Route::get('', [AuthController::class, 'loginPage']);
});

Route::prefix('login')->group(function () {
    Route::get('', [AuthController::class, 'loginPage']);
    Route::post('', [AuthController::class, 'login']);
});

Route::prefix('logout')->group(function () {
    Route::get('', [AuthController::class, 'logout']);
});

Route::prefix('home')->group(function () {
    Route::get('', [HomeController::class, 'viewHome']);
    Route::post('/getData', [HomeController::class, 'getData']);
});

Route::prefix('order-review')->group(function () {
    Route::get('', [OrderReviewController::class, 'index']);
    Route::post('getData', [OrderReviewController::class, 'getData']);
    Route::get('excel', [OrderReviewController::class, 'excel']);
});

Route::prefix('order-manager')->group(function () {
    Route::get('', [OrderManagerController::class, 'index']);
    Route::post('getData', [OrderManagerController::class, 'getData']);
    Route::get('excel', [OrderManagerController::class, 'excel']);
    Route::put('update', [OrderManagerController::class, 'updateData']);
    Route::put('updateAssign', [OrderManagerController::class, 'updateAssign']);
});

Route::get('forgot-password', function () {
    return view('Auth.forgot-password');
});

Route::get('change-password/{id}', [AuthController::class, 'find']);

// Authentication
Route::prefix('auth')->group(function () {
    Route::post('/send-email', [AuthController::class, 'sendEmail']);
    Route::put('/reset-password', [AuthController::class, 'updatePassword']);
});

// promo
Route::prefix('promo')->group(function () {
    Route::get('', [PromoController::class, 'index']);
    Route::get('getData', [PromoController::class, 'getData']);
    Route::get('add-promo', [PromoController::class, 'formAddPromo']);
    Route::get('edit-promo/{id}', [PromoController::class, 'formEditPromo']);
    Route::post('', [PromoController::class, 'savePromo']);
    Route::put('', [PromoController::class, 'editPromo']);
    Route::get('update-status-promo/{id}', [PromoController::class, 'updatePromo']);
});

// product settings
Route::prefix('product-settings')->group(function () {
    Route::get('', [ProductSettingsController::class, 'index']);
    Route::post('', [ProductSettingsController::class, 'saveProductSettings']);
    Route::post('update', [ProductSettingsController::class, 'editProductSettings']);
    Route::post('getData', [ProductSettingsController::class, 'getData']);
    Route::get('add-product-settings', [ProductSettingsController::class, 'formAdd']);
    Route::get('edit-product-settings/{id}', [ProductSettingsController::class, 'formEdit']);
    Route::get('delete-product-settings/{id}', [ProductSettingsController::class, 'deleteProductSettings']);
});

// customer database
Route::prefix('customer-database')->group(function () {
    Route::get('', [CustomerDatabaseController::class, 'index']);
    Route::post('getData', [CustomerDatabaseController::class, 'getData']);
    Route::post('getDataListOrder', [CustomerDatabaseController::class, 'getDataOrderCustomer']);
    Route::get('detail-order-customer-database/{id}', [CustomerDatabaseController::class, 'getDetailData']);
    Route::get('delete-customer-database/{id}', [CustomerDatabaseController::class, 'deleteCustomerDatabase']);
});

// referral info
Route::prefix('referral-info')->group(function () {
    Route::get('', [ReferralInfoController::class, 'index']);
    Route::post('getData', [ReferralInfoController::class, 'getData']);
});

// reporting
Route::prefix('reporting')->group(function () {
    Route::get('', [ReportingController::class, 'index']);
    Route::post('getData', [ReportingController::class, 'getData']);
    Route::get('excel', [ReportingController::class, 'excel']);
});

// User
Route::prefix('cms-user-manager')->group(function () {
    Route::get('', [CmsUserManagerController::class, 'index']);
    Route::post('', [CmsUserManagerController::class, 'saveData']);
    Route::put('', [CmsUserManagerController::class, 'editData']);
    Route::post('getData', [CmsUserManagerController::class, 'getData']);
    Route::get('add-cms-user-manager', [CmsUserManagerController::class, 'formAdd']);
    Route::get('edit-cms-user-manager/{id}', [CmsUserManagerController::class, 'formEdit']);
    Route::get('delete-cms-user-manager/{id}', [CmsUserManagerController::class, 'deleteData']);
});

// Driver
Route::prefix('driver-manager')->group(function () {
    Route::get('getData', [DriverManagerController::class, 'getData']);
    Route::get('', [DriverManagerController::class, 'index']);
    Route::put('product-driver', [DriverManagerController::class, 'productDriver']);
    Route::post('', [DriverManagerController::class, 'saveData']);
    Route::put('', [DriverManagerController::class, 'editData']);
    Route::put('produk-setting/{id}', [DriverManagerController::class, 'settingProduk']);
    Route::get('get-produk-setting/{id}', [DriverManagerController::class, 'getProdukSetting']);
    Route::put('save-pin', [DriverManagerController::class, 'editPin']);
    Route::get('add-driver-manager', [DriverManagerController::class, 'formAdd']);
    Route::get('edit-driver-manager/{id}', [DriverManagerController::class, 'formEdit']);
    Route::get('reset-pin-driver/{id}', [DriverManagerController::class, 'formEditPin']);
    Route::get('delete-driver-manager/{id}', [DriverManagerController::class, 'deleteData']);
    Route::get('placeid', [DriverManagerController::class, 'getPlaceId']);
    Route::get('address', [DriverManagerController::class, 'findAddressBasedOnPlaceId']);
});

// Utilities
Route::prefix('utilities')->group(function () {
    Route::get('payment-method-setting', [UtilitiesController::class, 'paymentMethodSetting']);
    Route::post('payment-method-setting/save', [UtilitiesController::class, 'savePaymentMethodSetting']);
    Route::post('payment-method-setting/update', [UtilitiesController::class, 'updatePaymentMethodSetting']);
    Route::get('payment-method-setting/delete/{id}', [UtilitiesController::class, 'deletePaymentMethodSetting']);

    Route::get('payment-method', [UtilitiesController::class, 'paymentMethod']);
    Route::get('payment-method/add', [UtilitiesController::class, 'addPaymentMethod']);
    Route::post('payment-method/save', [UtilitiesController::class, 'savePaymentMethod']);
    Route::get('payment-method/edit/{id}', [UtilitiesController::class, 'editPaymentMethod']);
    Route::put('payment-method/update', [UtilitiesController::class, 'updatePaymentMethod']);
    Route::get('payment-method/delete/{id}', [UtilitiesController::class, 'deletePaymentMethod']);
});

// Order Reconciliation
Route::prefix('order-reconciliation')->group(function () {
    Route::get('', [OrderReconciliationController::class, 'index']);
    Route::post('getData', [OrderReconciliationController::class, 'getData']);
    Route::post('', [OrderReconciliationController::class, 'saveData']);
    Route::get('excel', [OrderReconciliationController::class, 'excel']);
});
