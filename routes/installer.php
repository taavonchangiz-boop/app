<?php

use App\Http\Controllers\InstallerController;
use Illuminate\Support\Facades\Route;

Route::prefix('install')->name('installer.')->controller(InstallerController::class)->group(function (): void {
    Route::get('/', 'requirements')->name('requirements');
    Route::post('/requirements', 'confirmRequirements')->name('requirements.confirm');
    Route::get('/database', 'database')->name('database');
    Route::post('/database', 'storeDatabase')->name('database.store');
    Route::get('/application', 'application')->name('application');
    Route::post('/application', 'storeApplication')->name('application.store');
    Route::get('/admin', 'admin')->name('admin');
    Route::post('/admin', 'storeAdmin')->name('admin.store');
    Route::get('/initialize', 'initialize')->name('initialize');
    Route::post('/initialize', 'runInitialization')->name('initialize.run');
    Route::get('/complete', 'complete')->name('complete');
});
