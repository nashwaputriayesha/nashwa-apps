<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;

Route::resource('patients', PatientController::class);

Route::get('/', function () {
    return view('home');
})->name('home');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.welcome');
    })->name('dashboard');
});
