<?php

use App\Livewire\LandingPage;
use App\Livewire\Login;
use App\Livewire\Otp;
use App\Livewire\Property;
use App\Livewire\Register;
use App\Livewire\Home;
use App\Livewire\Bid;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingPage::class);
Route::get('/login', \App\Livewire\Login::class);
Route::get('/register', \App\Livewire\Register::class);
Route::get('/otp', \App\Livewire\Otp::class);
Route::get('/home', \App\Livewire\Home::class);
Route::get('/property', \App\Livewire\Property::class);
Route::get('/bid', \App\Livewire\Bid::class);
// 