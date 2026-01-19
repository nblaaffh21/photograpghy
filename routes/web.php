<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Models\Gallery;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Photography Service
|--------------------------------------------------------------------------
*/

/**
 * RUTE PUBLIK
 */
Route::get('/', function () {
    $galleries = Gallery::latest()->get();

    return view('welcome', compact('galleries'));
})->name('welcome');

// Rute untuk proses simpan data booking
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');

// Rute untuk menampilkan form order berdasarkan slug paket
Route::get('/order/{package}', [BookingController::class, 'order'])
    ->name('booking.order')
    ->where('package', '[A-Za-z0-9\-]+');

/**
 * RUTE AUTENTIKASI
 */
Auth::routes();

/**
 * RUTE USER TERAUTENTIKASI (Wajib Login)
 */
Route::middleware(['auth'])->group(function () {
    // Rute Riwayat Pesanan Saya
    Route::get('/riwayat-pesanan', [BookingController::class, 'myHistory'])->name('user.history');
    Route::get('/booking/{id}/checkout', [BookingController::class, 'checkout'])->name('user.checkout');
    Route::post('/booking/{id}/payment', [BookingController::class, 'storePayment'])->name('user.payment.store');
    Route::get('/booking/{id}/invoice', [BookingController::class, 'showInvoice'])->name('user.invoice');
});

/**
 * RUTE KHUSUS ADMIN (Wajib Login & Role Admin)
 */
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard Utama Admin
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Manajemen Portofolio Foto (CRUD)
    Route::resource('gallery', GalleryController::class);

    /**
     * Grouping Admin Routes (Prefix: admin, Name: admin.)
     */
    Route::prefix('admin')->name('admin.')->group(function () {

        // Menampilkan daftar pesanan di admin/bookings/index.blade.php
        Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');

        // Mengubah status (Gunakan PATCH untuk update sebagian data)
        // Disamakan dengan form: admin.bookings.updateStatus
        Route::patch('/bookings/{id}/status', [BookingController::class, 'updateStatus'])->name('bookings.updateStatus');

        // Menghapus pesanan
        Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');

        Route::patch('/admin/bookings/{id}/verify', [BookingController::class, 'verifyPayment'])->name('admin.bookings.verify');

    });
});
