<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\GudangManager;

Route::get('/', function () {
    return view('home');
});

Route::get('/gudang', GudangManager::class);

