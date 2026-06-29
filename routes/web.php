<?php

use App\Http\Controllers\MhsController;
use Illuminate\Support\Facades\Route;

// Menu utama dashboard / datamhs 
Route::get('/datamhs', [MhsController::class, 'index'])->name('mhs.index');
Route::get('/datamhs/create', [MhsController::class, 'create'])->name('mhs.create');
Route::post('/datamhs', [MhsController::class, 'store'])->name('mhs.store');
Route::get('/datamhs/{nim}/edit', [MhsController::class, 'edit'])->name('mhs.edit');
Route::put('/datamhs/{nim}', [MhsController::class, 'update'])->name('mhs.update');
Route::delete('/datamhs/{nim}', [MhsController::class, 'destroy'])->name('mhs.destroy');