<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/backoffice/clients', [App\Http\Controllers\BackoficeController::class, 'clients'])->name('backoffice.clients');

Route::get('/backoffice', [App\Http\Controllers\BackoficeController::class, 'dashboard'])->name('backoffice');

Route::get('/backoffice/inventaire', [App\Http\Controllers\BackoficeController::class, 'inventaire'])->name('backoffice.inventaire');
