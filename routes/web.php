<?php

use App\Livewire\LandingPage;
use App\Livewire\Login;
use App\Livewire\Otp;
use App\Livewire\Register;
use App\Livewire\Home;
use App\Livewire\Bid;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

Route::get('/', LandingPage::class);
// Dev helper: serve images from the repository `assets/images` folder so SVGs
// used during design preview are available without copying into `public/`.
Route::get('/assets/images/{file}', function ($file) {
	$path = base_path('assets/images/' . $file);
	if (! file_exists($path)) {
		abort(404);
	}
	return Response::file($path);
});
Route::get('/login', \App\Livewire\Login::class);
Route::get('/register', \App\Livewire\Register::class);
Route::get('/otp', \App\Livewire\Otp::class);
Route::get('/home', \App\Livewire\Home::class);
Route::get('/listing', \App\Livewire\Property::class);
Route::get('/listing/{id}', \App\Livewire\Property::class)->name('listing.show');
Route::get('/bid', \App\Livewire\Bid::class);
Route::get('/bid/{id}', \App\Livewire\Bid::class)->name('bid.show');

Route::get('/profile', function () {
    return view('profile');
})->middleware('auth')->name('profile');
Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');

// 