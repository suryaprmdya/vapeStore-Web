<?php

use App\Livewire\Pages\Account\Address;
use App\Livewire\Pages\Account\Orders;
use App\Livewire\Pages\Account\Profile;
use App\Livewire\Pages\Products\ProductsIndex;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\ProfileController;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {

    Route::get('/account/profile', Profile::class)
        ->name('account.profile');

    Route::get('/account/orders', Orders::class)
        ->name('account.orders');

    Route::get('/account/address', Address::class)
        ->name('account.address');
});

Route::view('shop', 'shop')
    ->middleware(['auth'])
    ->name('shop');

Route::get('products', ProductsIndex::class)
    // ->middleware(['auth'])
    ->name('products.index');
// Route::view('account/profile', 'account')
//     ->middleware(['auth'])
//     ->name('account.profile');


// Route::middleware(['auth'])->group(function () {
//     Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
//     Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::put('password', [ProfileController::class, 'updatePassword'])->name('password.update');
// });

Route::view('carts', 'carts')
    ->middleware(['auth'])
    ->name('carts');

require __DIR__ . '/auth.php';
