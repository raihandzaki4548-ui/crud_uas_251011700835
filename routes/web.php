
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HotelController;
use App\Models\Hotel;

// Halaman Publik
Route::get('/', function () {
    $hotels = Hotel::all();
    return view('home', compact('hotels'));
})->name('home');

// Halaman Login
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Halaman Admin
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Export PDF
    Route::get('/hotels-export-pdf', [HotelController::class, 'exportPdf'])
        ->name('hotels.export-pdf');

    // CRUD Data Kamar
    Route::resource('/hotels', HotelController::class);

});
