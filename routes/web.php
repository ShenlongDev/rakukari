<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\dashboard\ProductController;
use App\Http\Controllers\dashboard\SettingController;
use App\Http\Controllers\dashboard\ProfileController;
use App\Http\Controllers\authentications\AuthController;
use App\Http\Controllers\dashboard\UserManagementController;
use App\Http\Controllers\dashboard\HomeController;
use App\Http\Controllers\service\ServiceController;

// authentication
Route::get('/login', [AuthController::class, 'login_view'])->name('login_view');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'register_view'])->name('register_view');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/forgot-password', [AuthController::class, 'forgot_password_view'])->name('forgot_password_view');
Route::post('/forgot-password', [AuthController::class, 'forgot_password'])->name('forgot_password');

Route::get('/terms', [ServiceController::class, 'terms_of_service_view'])->name('terms_of_service_view');



Route::group(['middleware' => ['auth']], function() {
    Route::get('/', [HomeController::class, 'home_view'])->name('home');
    Route::get('/profile', [ProfileController::class, 'profile_view'])->name('profile');
    Route::post('/profile-update', [ProfileController::class, 'profile_update'])->name('profile_update');
    Route::post('/password-update', [ProfileController::class, 'password_update'])->name('password_update');
    Route::get('/setting', [SettingController::class, 'setting_view'])->name('setting');
    Route::post('/setting-update', [SettingController::class, 'setting_update'])->name('setting_update');
    
    Route::group(['middleware' => 'admin'], function () {
        Route::get('/user-list', [UserManagementController::class, 'user_list_view'])->name('user_list');
        Route::get('/user-list/user-delete', [UserManagementController::class, 'user_delete'])->name('user_delete');
        Route::get('/user-list/user-permit', [UserManagementController::class, 'user_permit'])->name('user_permit');
    });

    Route::get('/product-list', [ProductController::class, 'product_list_view'])->name('product_list');
    Route::get('/product-list/is-mailed', [ProductController::class, 'change_product_mail_notification_status'])->name('change_product_mail_notification_status');
    Route::get('/product-list/batch-mailed', [ProductController::class, 'batch_mailed'])->name('batch_mailed');
    Route::get('/product-add', [ProductController::class, 'product_add'])->name('product_add');
    Route::get('/change-product-register-percent', [ProductController::class, 'change_product_register_percent'])->name('change_product_register_percent');
    Route::post('/get-registered-products-count', [ProductController::class, 'get_registered_products_count'])->name('get_registered_products_count');
    Route::get('/change-registering-status', [ProductController::class, 'change_registering_status'])->name('change_registering_status');
    Route::get('/save-file-information', [ProductController::class, 'save_file_information_to_register_product'])->name('save_file_information_to_register_product');
    Route::get('/reset-product-register', [ProductController::class, 'reset_product_register'])->name('reset_product_register');
    Route::post('/pause-resume-registering', [ProductController::class, 'pause_resume_registering'])->name('pause_resume_registering');
    Route::get('/check-updated-product-registering-status', [ProductController::class, 'check_updated_product_registering_status'])->name('check_updated_product_registering_status');
    
    Route::get('/product-error', [ProductController::class, 'product_error_view'])->name('product_error');
    Route::get('/download-extension', [ProductController::class, 'download_extension'])->name('download_extension');
    
    Route::get('/update-product-target-price-direct', [ProductController::class, 'update_product_target_price_direct'])->name('update_product_target_price_direct');
    Route::get('/direct-price-update', [ProductController::class, 'direct_price_update'])->name('direct_price_update');
    Route::get('/search-product', [ProductController::class, 'search_product'])->name('search_product');
    Route::post('/get-all-products', [ProductController::class, 'get_all_products'])->name('get_all_products');
    Route::post('/delete-products', [ProductController::class, 'delete_products'])->name('delete_products');
});

