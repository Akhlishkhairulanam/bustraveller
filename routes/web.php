<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\TravelInfo;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TravelInfoController;

// Redirect /login untuk menghindari error Route [login] not defined
Route::get('/login', fn() => redirect()->route('google.login'))->name('login');

// Logout route
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');

// Landing Page - Menampilkan info travel pertama
Route::get('/', function () {
    $info = TravelInfo::first(); // Ambil data info travel jika ada
    return view('landing', compact('info'));
})->name('home');

// Login Google
Route::get('/auth/google', fn() => Socialite::driver('google')->redirect())->name('google.login');

Route::get('/auth/google/callback', function () {
    $googleUser = Socialite::driver('google')->stateless()->user();

    $user = User::updateOrCreate([
        'email' => $googleUser->getEmail(),
    ], [
        'name' => $googleUser->getName(),
        'password' => bcrypt(str()->random(16)),
    ]);

    Auth::login($user);

    return redirect('/form-peminjaman');
});

// Form Peminjaman
Route::get('/form-peminjaman', function () {
    return view('form');
})->middleware('auth');

// Proses Booking - redirect ke WhatsApp
Route::post('/booking', function (Request $request) {
    $booking = Booking::create([
        'user_id' => Auth::id(),
        'tujuan' => $request->tujuan,
        'tanggal' => $request->tanggal,
        'jumlah_penumpang' => $request->jumlah,
    ]);

    $pesan = "Halo, saya ingin memesan bus.%0A"
        . "Nama: " . Auth::user()->name . "%0A"
        . "Tujuan: $request->tujuan%0A"
        . "Tanggal: $request->tanggal%0A"
        . "Jumlah Penumpang: $request->jumlah";

    return redirect()->away("https://wa.me/6281234567890?text={$pesan}");
})->middleware('auth');

// Menyimpan data order
Route::post('/order', [OrderController::class, 'store'])->name('order.store')->middleware('auth');

// Admin TravelInfo (CRUD)
Route::resource('travel', TravelInfoController::class);

// Untuk user biasa (index & show)
Route::get('/travel', [TravelInfoController::class, 'index'])->name('travel.index');
Route::get('/travel/{travelInfo}', [TravelInfoController::class, 'show'])->name('travel.show');
