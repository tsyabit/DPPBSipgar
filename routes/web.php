<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\PenyediaWisataController;
use App\Http\Controllers\PenyediaPenginapanController;
use App\Http\Controllers\TourGuideController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Provider\ProviderOrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Auth\AuthController;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Guest routes (login, register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware(['auth', 'role:pengunjung'])->group(function () {
    Route::get('/', [VisitorController::class, 'home']);
    Route::get('/wisata', [VisitorController::class, 'wisataIndex']);
    Route::get('/wisata/{wisata}', [VisitorController::class, 'wisataShow']);
    Route::get('/penginapan', [VisitorController::class, 'penginapanIndex']);
    Route::get('/penginapan/{penginapan}', [VisitorController::class, 'penginapanShow']);
    Route::get('/tour-guides', [VisitorController::class, 'tourGuideIndex']);
    Route::get('/tour-guides/{tourGuide}', [VisitorController::class, 'tourGuideShowshow'])->name('tour_guides.show');
    Route::get('/profile', [VisitorController::class, 'profile']);
    Route::get('/payment', [VisitorController::class, 'payment']);
});


Route::middleware(['auth', 'role:penyedia_wisata'])->prefix('penyedia-wisata')->group(function () {
    Route::get('/dashboard', [PenyediaWisataController::class, 'dashboard']);
    Route::get('/create', [PenyediaWisataController::class, 'create']);
    Route::post('/store', [PenyediaWisataController::class, 'store']);
    Route::get('/orders', [PenyediaWisataController::class, 'orders']);
    Route::get('/profile', [PenyediaWisataController::class, 'profile']);
});

Route::middleware(['auth', 'role:penyedia_penginapan'])->prefix('penyedia-penginapan')->group(function () {
    Route::get('/dashboard', [PenyediaPenginapanController::class, 'dashboard']);
    Route::get('/penginapan/{penginapan}/rooms', [PenyediaPenginapanController::class, 'rooms']);
    Route::get('/orders', [PenyediaPenginapanController::class, 'orders']);
    Route::get('/profile', [PenyediaPenginapanController::class, 'profile']);
});

Route::middleware(['auth', 'role:tour_guide'])->prefix('tour-guide')->group(function () {
    Route::get('/dashboard', [TourGuideController::class, 'dashboard']);
    Route::get('/orders', [TourGuideController::class, 'orders']);
    Route::get('/profile', [TourGuideController::class, 'profile']);
});

Route::middleware(['auth', 'role:pengunjung'])->group(function () {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/pay', [OrderController::class, 'pay'])->name('orders.pay');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

Route::middleware(['auth'])->prefix('provider')->group(function () {

    Route::middleware('role:penyedia_wisata,penyedia_penginapan,tour_guide')
        ->group(function () {

        Route::get('/orders', 
            [ProviderOrderController::class, 'index']
        )->name('provider.orders.index');

        Route::get('/orders/{orderItem}', 
            [ProviderOrderController::class, 'show']
        )->name('provider.orders.show');

        Route::patch('/orders/{orderItem}/status', 
            [ProviderOrderController::class, 'updateStatus']
        )->name('provider.orders.updateStatus');

    });

});

Route::middleware(['auth'])->group(function () {
    Route::get('/review/{orderItem}/create', [ReviewController::class, 'create'])
        ->name('reviews.create');

    Route::post('/review/{orderItem}', [ReviewController::class, 'store'])
        ->name('reviews.store');
});
