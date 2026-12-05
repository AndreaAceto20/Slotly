<?php

use App\Http\Controllers\API\Admin_ProfessionalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\API\ServiceController;
use App\Http\Controllers\API\Admin_ServiceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProfessionalController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/services', [ServiceController::class, 'index'])->middleware(['auth', 'verified', 'role:admin,professional,client'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->middleware(['auth', 'verified', 'role:admin,professional,client'])->name('services.show');
Route::get('/professionals', [ProfessionalController::class, 'index'])->middleware(['auth', 'verified', 'role:admin, professional, client'])->name('professionals.index');
Route::get('/professionals/{professional:slug}', [ProfessionalController::class, 'show'])->middleware(['auth', 'verified', 'role:admin, professional, client'])->name('professionals.show');



// Admin Routes
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    // Services Routes
    Route::get('/admin/services', [Admin_ServiceController::class, 'index'])
        ->name('admin_services.index');
    Route::post('/admin/services', [Admin_ServiceController::class, 'store'])
        ->name('admin_services.store');
    Route::get('/admin/services/create', [Admin_ServiceController::class, 'create'])
        ->name('admin_services.create');
    Route::get('/admin/services/{service:slug}', [Admin_ServiceController::class, 'show'])
        ->name('admin_services.show');
    Route::delete('/admin/services/{service}', [Admin_ServiceController::class, 'destroy'])
        ->name('admin_services.destroy');


    // Professionals Routes
    Route::get('/admin/professionals', [Admin_ProfessionalController::class, 'index'])
        ->name('admin_professionals.index');
    Route::post('/admin/professionals', [Admin_ProfessionalController::class, 'store'])
        ->name('admin_professionals.store');
    Route::get('/admin/professionals/create', [Admin_ProfessionalController::class, 'create'])
        ->name('admin_professionals.create');
    Route::get('admin/professionals/{professional:slug}', [Admin_ProfessionalController::class, 'show'])
        ->name('admin_professionals.show');
    Route::delete('admin/professionals/{professional:slug}', [Admin_ProfessionalController::class, 'destroy'])
        ->name('admin_professionals.destroy');
});

require __DIR__ . '/auth.php';
