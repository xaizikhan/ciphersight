<?php

use App\Http\Controllers\EncryptionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('/');
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/my-images', [HomeController::class, 'myImages'])->name('my-images');
    Route::get('/security', [HomeController::class, 'security'])->name('security');
    Route::get('/analytics', [HomeController::class, 'analyticPage'])->name('analytics');
    Route::get('/analytics/chart-data',       [HomeController::class, 'chartData'])->name('analytics.chart');
    Route::get('/analytics/recent-activity',  [HomeController::class, 'recentActivity'])->name('analytics.activity');

    Route::post('/upload', [EncryptionController::class, 'upload'])->name('upload');
    Route::post('/encrypt/{image}', [EncryptionController::class, 'process'])->name('encrypt.process');
    Route::post('/decrypt/{image}', [EncryptionController::class, 'decrypt'])->name('decrypt.process');
    Route::delete('/delete-images/{image}', [EncryptionController::class, 'destroy'])->name('delete-images');
    
    Route::get('/chart-data', [EncryptionController::class, 'chartData'])->name('chart.data');

    


    Route::get('/settings',              [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings',             [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/api-key',     [SettingsController::class, 'generateApiKey'])->name('settings.apikey');
    Route::post('/settings/reset',       [SettingsController::class, 'reset'])->name('settings.reset');
    Route::delete('/settings/account',   [SettingsController::class, 'deleteAccount'])->name('settings.delete-account');

    Route::post('/save-encryption-setting',     [SettingsController::class, 'update'])->name('save-encryption-setting');
    Route::post('/save-account-setting',     [SettingsController::class, 'profileSave'])->name('save-account-setting');
    

    
    
    
});

