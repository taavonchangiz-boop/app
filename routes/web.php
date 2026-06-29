<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Crm\CustomerController;
use App\Http\Controllers\Crm\LeadController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Work\FollowUpController;
use App\Http\Controllers\Work\TaskController;
use App\Http\Controllers\Security\RoleManagementController;
use App\Http\Controllers\Security\UserManagementController;
use App\Http\Middleware\EnsureApplicationIsInstalled;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware(EnsureApplicationIsInstalled::class)->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::middleware('auth')->group(function (): void {
        Route::get('/dashboard', DashboardController::class)->middleware('permission:dashboard.view')->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::prefix('crm')->name('crm.')->group(function (): void {
            Route::get('/customers', [CustomerController::class, 'index'])->middleware('permission:customers.view')->name('customers.index');
            Route::get('/customers/create', [CustomerController::class, 'create'])->middleware('permission:customers.create')->name('customers.create');
            Route::post('/customers', [CustomerController::class, 'store'])->middleware('permission:customers.create')->name('customers.store');
            Route::get('/customers/{customer}', [CustomerController::class, 'show'])->middleware('permission:customers.view')->name('customers.show');
            Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->middleware('permission:customers.edit')->name('customers.edit');
            Route::put('/customers/{customer}', [CustomerController::class, 'update'])->middleware('permission:customers.edit')->name('customers.update');
            Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->middleware('permission:customers.delete')->name('customers.destroy');

            Route::get('/leads', [LeadController::class, 'index'])->middleware('permission:leads.view')->name('leads.index');
            Route::get('/leads/create', [LeadController::class, 'create'])->middleware('permission:leads.create')->name('leads.create');
            Route::post('/leads', [LeadController::class, 'store'])->middleware('permission:leads.create')->name('leads.store');
            Route::get('/leads/{lead}', [LeadController::class, 'show'])->middleware('permission:leads.view')->name('leads.show');
            Route::get('/leads/{lead}/edit', [LeadController::class, 'edit'])->middleware('permission:leads.edit')->name('leads.edit');
            Route::put('/leads/{lead}', [LeadController::class, 'update'])->middleware('permission:leads.edit')->name('leads.update');
            Route::post('/leads/{lead}/make-customer', [LeadController::class, 'makeCustomer'])->middleware('permission:leads.edit')->name('leads.make-customer');
            Route::delete('/leads/{lead}', [LeadController::class, 'destroy'])->middleware('permission:leads.delete')->name('leads.destroy');
        });


        Route::prefix('work')->name('work.')->group(function (): void {
            Route::get('/tasks', [TaskController::class, 'index'])->middleware('permission:tasks.view')->name('tasks.index');
            Route::get('/tasks/create', [TaskController::class, 'create'])->middleware('permission:tasks.manage')->name('tasks.create');
            Route::post('/tasks', [TaskController::class, 'store'])->middleware('permission:tasks.manage')->name('tasks.store');
            Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->middleware('permission:tasks.manage')->name('tasks.edit');
            Route::put('/tasks/{task}', [TaskController::class, 'update'])->middleware('permission:tasks.manage')->name('tasks.update');
            Route::patch('/tasks/{task}/done', [TaskController::class, 'done'])->middleware('permission:tasks.manage')->name('tasks.done');
            Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->middleware('permission:tasks.manage')->name('tasks.destroy');

            Route::get('/followups', [FollowUpController::class, 'index'])->middleware('permission:followups.view')->name('followups.index');
            Route::get('/followups/create', [FollowUpController::class, 'create'])->middleware('permission:followups.manage')->name('followups.create');
            Route::post('/followups', [FollowUpController::class, 'store'])->middleware('permission:followups.manage')->name('followups.store');
            Route::get('/followups/{followup}/edit', [FollowUpController::class, 'edit'])->middleware('permission:followups.manage')->name('followups.edit');
            Route::put('/followups/{followup}', [FollowUpController::class, 'update'])->middleware('permission:followups.manage')->name('followups.update');
            Route::patch('/followups/{followup}/done', [FollowUpController::class, 'done'])->middleware('permission:followups.manage')->name('followups.done');
            Route::delete('/followups/{followup}', [FollowUpController::class, 'destroy'])->middleware('permission:followups.manage')->name('followups.destroy');
        });

        Route::prefix('security')->name('security.')->group(function (): void {
            Route::get('/users', [UserManagementController::class, 'index'])->middleware('permission:users.view')->name('users.index');
            Route::get('/users/create', [UserManagementController::class, 'create'])->middleware('permission:users.create')->name('users.create');
            Route::post('/users', [UserManagementController::class, 'store'])->middleware('permission:users.create')->name('users.store');
            Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->middleware('permission:users.edit')->name('users.edit');
            Route::put('/users/{user}', [UserManagementController::class, 'update'])->middleware('permission:users.edit')->name('users.update');
            Route::patch('/users/{user}/status', [UserManagementController::class, 'toggleStatus'])->middleware('permission:users.edit')->name('users.status');

            Route::get('/roles', [RoleManagementController::class, 'index'])->middleware('permission:roles.view')->name('roles.index');
            Route::get('/roles/create', [RoleManagementController::class, 'create'])->middleware('permission:roles.manage')->name('roles.create');
            Route::post('/roles', [RoleManagementController::class, 'store'])->middleware('permission:roles.manage')->name('roles.store');
            Route::get('/roles/{role}/edit', [RoleManagementController::class, 'edit'])->middleware('permission:roles.manage')->name('roles.edit');
            Route::put('/roles/{role}', [RoleManagementController::class, 'update'])->middleware('permission:roles.manage')->name('roles.update');
            Route::patch('/roles/{role}/status', [RoleManagementController::class, 'toggleStatus'])->middleware('permission:roles.manage')->name('roles.status');
        });
    });
});
