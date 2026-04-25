<?php

use App\Http\Controllers\ImtController;
use Illuminate\Support\Facades\Route;

Route::get('/',               [ImtController::class, 'index'])->name('imt.form');
Route::post('/hitung',        [ImtController::class, 'hitung'])->name('imt.hitung');
Route::get('/data/{no_hp}',   [ImtController::class, 'show'])->name('imt.show');
Route::get('/edit/{no_hp}',   [ImtController::class, 'edit'])->name('imt.edit');
Route::post('/update/{no_hp}',[ImtController::class, 'update'])->name('imt.update');
Route::get('/hasil/{no_hp}',  [ImtController::class, 'hasil'])->name('imt.hasil');
Route::get('/list',           [ImtController::class, 'list'])->name('imt.list');