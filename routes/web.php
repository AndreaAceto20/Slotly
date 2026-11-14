<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\API\ServiceController;
use App\Http\Controllers\API\Admin_ServiceController;
use Illuminate\Support\Facades\Route;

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
Route::get('/services/{service}', [ServiceController::class, 'show'])->middleware(['auth', 'verified', 'role:admin,professional,client'])->name('services.show');




Route::get('/admin/services', [Admin_ServiceController::class, 'index'])->middleware(['auth', 'verified', 'role:admin'])->name('admin_services.index');
require __DIR__ . '/auth.php';
Route::get('/admin/services/{service}', [Admin_ServiceController::class, 'show'])
    ->middleware(['auth', 'verified', 'role:admin'])
    ->name('service_admin.show');
