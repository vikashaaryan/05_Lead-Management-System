<?php

use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\LeadController;
use App\Http\Controllers\admin\ReportController;
use App\Http\Controllers\admin\TimelineController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'Home'])->name('home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/followups', [DashboardController::class, 'followups'])->name('followups');
    Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/create', [LeadController::class, 'create'])->name('leads.create');
    Route::post('/leads/store', [LeadController::class, 'store'])->name('leads.store');
    Route::get('/leads/{id}', [LeadController::class, 'show'])->name('leads.show');
    Route::get('/leads/{id}/edit-status', [LeadController::class, 'editStatus'])->name('leads.editStatus');
    Route::post('/leads/{id}/update-status', [LeadController::class, 'updateStatus'])->name('leads.updateStatus');
    Route::get('/leads/{id}/assign', [LeadController::class, 'assignForm'])->name('leads.assignForm');
    Route::post('/leads/{id}/assign', [LeadController::class, 'assignLead'])->name('leads.assignLead');
    Route::get('/leads/{id}/add-note', [LeadController::class, 'createNote'])->name('leads.createNote');
    Route::post('/leads/{id}/store-note', [LeadController::class, 'storeNote'])->name('leads.storeNote');
    Route::get('/leads/{id}/edit', [LeadController::class, 'edit'])->name('leads.edit');
    Route::post('/leads/{id}/update', [LeadController::class, 'update'])->name('leads.update');
    Route::delete('/leads/{id}/delete', [LeadController::class, 'destroy'])->name('leads.destroy');
      Route::get('/timeline', [TimelineController::class, 'index'])->name('timeline.index');
       Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users/{id}/update', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}/delete', [UserController::class, 'destroy'])->name('users.destroy');
     Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

Route::prefix('teamleader')->name('teamleader.')->group(function () {
    Route::get('/', [\App\Http\Controllers\teamleader\DashboardController::class, 'dashboard'])->name('dashboard');

    Route::get('/leads', [\App\Http\Controllers\teamleader\LeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/create', [\App\Http\Controllers\teamleader\LeadController::class, 'create'])->name('leads.create');
    Route::post('/leads/store', [\App\Http\Controllers\teamleader\LeadController::class, 'store'])->name('leads.store');
    Route::get('/leads/{id}', [\App\Http\Controllers\teamleader\LeadController::class, 'show'])->name('leads.show');

    Route::get('/leads/{id}/edit-status', [\App\Http\Controllers\teamleader\LeadController::class, 'editStatus'])->name('leads.editStatus');
    Route::post('/leads/{id}/update-status', [\App\Http\Controllers\teamleader\LeadController::class, 'updateStatus'])->name('leads.updateStatus');

    Route::get('/leads/{id}/assign', [\App\Http\Controllers\teamleader\LeadController::class, 'assignForm'])->name('leads.assignForm');
    Route::post('/leads/{id}/assign', [\App\Http\Controllers\teamleader\LeadController::class, 'assignLead'])->name('leads.assignLead');
});


Route::get('/sales-persons', [\App\Http\Controllers\salesperson\DashboardController::class, 'salesperson'])->name('salespersons');
