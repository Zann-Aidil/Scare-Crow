<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;

/*
|--------------------------------------------------------------------------
| Web Routes - Scarecrow Monitoring
|--------------------------------------------------------------------------
*/

// Dashboard realtime monitoring
Route::get('/', Dashboard::class)->name('dashboard');
