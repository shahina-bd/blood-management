<?php

use App\Http\Controllers\BloodDonorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('frontend.index');
})->name('frontend.index');

Route::view('/about', 'frontend.about')->name('about');
Route::view('/campaigns', 'frontend.campaigns')->name('campaigns');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/become-a-donor', [App\Http\Controllers\DonorRegistrationController::class, 'create'])->name('donor.register.create');
    Route::post('/become-a-donor', [App\Http\Controllers\DonorRegistrationController::class, 'store'])->name('donor.register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    //blood-donor
    Route::get('/blood-donors', [BloodDonorController::class, 'index'])->name('blood-donors.index');
    Route::get('/blood-donors/create', [BloodDonorController::class, 'create'])->name('blood-donors.create');
    Route::post('/blood-donors', [BloodDonorController::class, 'store'])->name('blood-donors.store');

    Route::get('/blood-donors/{id}/edit', [BloodDonorController::class, 'edit'])->name('blood-donors.edit');
    Route::put('/blood-donors/{id}', [BloodDonorController::class, 'update'])->name('blood-donors.update');

    Route::delete('/blood-donors/{id}', [BloodDonorController::class, 'destroy'])->name('blood-donors.delete');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/blood-groups', [\App\Http\Controllers\BloodGroupController::class, 'index'])->name('blood-groups.index');
    Route::get('/blood-groups/create', [\App\Http\Controllers\BloodGroupController::class, 'create'])->name('blood-groups.create');
    Route::post('/blood-groups/store', [\App\Http\Controllers\BloodGroupController::class, 'store'])->name('blood-groups.store');
    Route::get('/blood-groups/edit/{id}', [\App\Http\Controllers\BloodGroupController::class, 'edit'])->name('blood-groups.edit');
    Route::post('/blood-groups/update/{id}', [\App\Http\Controllers\BloodGroupController::class, 'update'])->name('blood-groups.update');
    Route::post('/blood-groups/delete/{id}', [\App\Http\Controllers\BloodGroupController::class, 'destroy'])->name('blood-groups.delete');

    // Blood Requests
    Route::get('/blood-requests', [\App\Http\Controllers\BloodRequestController::class, 'index'])->name('blood-requests.index');
    Route::get('/blood-requests/create', [\App\Http\Controllers\BloodRequestController::class, 'create'])->name('blood-requests.create');
    Route::post('/blood-requests/store', [\App\Http\Controllers\BloodRequestController::class, 'store'])->name('blood-requests.store');
    Route::get('/blood-requests/edit/{id}', [\App\Http\Controllers\BloodRequestController::class, 'edit'])->name('blood-requests.edit');
    Route::post('/blood-requests/update/{id}', [\App\Http\Controllers\BloodRequestController::class, 'update'])->name('blood-requests.update');
    Route::post('/blood-requests/delete/{id}', [\App\Http\Controllers\BloodRequestController::class, 'destroy'])->name('blood-requests.delete');

    // Blood Tests
    Route::get('/blood-tests', [\App\Http\Controllers\BloodTestController::class, 'index'])->name('blood-tests.index');
    Route::get('/blood-tests/create', [\App\Http\Controllers\BloodTestController::class, 'create'])->name('blood-tests.create');
    Route::post('/blood-tests/store', [\App\Http\Controllers\BloodTestController::class, 'store'])->name('blood-tests.store');
    Route::get('/blood-tests/edit/{id}', [\App\Http\Controllers\BloodTestController::class, 'edit'])->name('blood-tests.edit');
    Route::post('/blood-tests/update/{id}', [\App\Http\Controllers\BloodTestController::class, 'update'])->name('blood-tests.update');
    Route::post('/blood-tests/delete/{id}', [\App\Http\Controllers\BloodTestController::class, 'destroy'])->name('blood-tests.delete');

    // Blood Inventory
    Route::get('/blood-inventories', [\App\Http\Controllers\BloodInventoryController::class, 'index'])->name('blood-inventories.index');
    Route::get('/blood-inventories/create', [\App\Http\Controllers\BloodInventoryController::class, 'create'])->name('blood-inventories.create');
    Route::post('/blood-inventories/store', [\App\Http\Controllers\BloodInventoryController::class, 'store'])->name('blood-inventories.store');
    Route::get('/blood-inventories/edit/{id}', [\App\Http\Controllers\BloodInventoryController::class, 'edit'])->name('blood-inventories.edit');
    Route::post('/blood-inventories/update/{id}', [\App\Http\Controllers\BloodInventoryController::class, 'update'])->name('blood-inventories.update');
    Route::post('/blood-inventories/delete/{id}', [\App\Http\Controllers\BloodInventoryController::class, 'destroy'])->name('blood-inventories.delete');
});



require __DIR__ . '/auth.php';

