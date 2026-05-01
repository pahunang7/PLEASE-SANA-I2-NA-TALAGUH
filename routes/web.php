<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyForRentController;
use App\Http\Controllers\RenterController;
use App\Http\Controllers\ViewingController;
use App\Http\Controllers\LeaseAgreementController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\BranchOfficeController;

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
    Route::resource('properties', PropertyForRentController::class);
    Route::resource('renters', RenterController::class);
    Route::resource('leases', LeaseAgreementController::class);
    Route::resource('owners', OwnerController::class);
    Route::resource('staff', StaffController::class);
    Route::resource('branches', BranchOfficeController::class);

Route::prefix('viewings')->name('viewings.')->group(function () {
    Route::get('/', [ViewingController::class, 'index'])->name('index');
    Route::get('/create', [ViewingController::class, 'create'])->name('create');
    Route::post('/', [ViewingController::class, 'store'])->name('store');

    Route::get('/{property_no}/{renter_no}/{viewing_date}', [ViewingController::class, 'show'])->name('show');
    Route::get('/{property_no}/{renter_no}/{viewing_date}/edit', [ViewingController::class, 'edit'])->name('edit');
    Route::put('/{property_no}/{renter_no}/{viewing_date}', [ViewingController::class, 'update'])->name('update');
    Route::delete('/{property_no}/{renter_no}/{viewing_date}', [ViewingController::class, 'destroy'])->name('destroy');
});
});

require __DIR__.'/auth.php';
