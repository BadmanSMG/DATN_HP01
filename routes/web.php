<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HangController;

    Route::get('/', function () {
    return view('welcome');
});
Route::get('/hangs', [App\Http\Controllers\HangController::class, 'index'])->name('hangs.index');
Route::get('/hangs/create', [App\Http\Controllers\HangController::class, 'create'])->name('hangs.create');
Route::post('/hangs', [App\Http\Controllers\HangController::class, 'store'])->name('hangs.store');
Route::get('/hangs/{hang}', [App\Http\Controllers\HangController::class, 'show'])->name('hangs.show');
Route::get('/hangs/{hang}/edit', [App\Http\Controllers\HangController::class, 'edit'])->name('hangs.edit');
Route::put('/hangs/{hang}', [App\Http\Controllers\HangController::class, 'update'])->name('hangs.update');
Route::delete('/hangs/{hang}', [App\Http\Controllers\HangController::class, 'destroy'])->name('hangs.destroy');
Route::resource('theloais', App\Http\Controllers\TheLoaiController::class);
Route::resource('maus', App\Http\Controllers\MauController::class);
Route::resource('kichcos', App\Http\Controllers\KichCoController::class);


