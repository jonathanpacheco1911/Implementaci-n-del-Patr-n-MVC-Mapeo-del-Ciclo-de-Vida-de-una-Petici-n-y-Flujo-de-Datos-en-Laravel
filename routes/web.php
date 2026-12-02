<?php

use App\Http\Controllers\LugarController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LugarController::class, 'index'])->name('lugares.index');
Route::get('/lugares/{id}', [LugarController::class, 'show'])->name('lugares.show');
Route::post('/lugares/{id}/contacto', [LugarController::class, 'contacto'])->name('lugares.contacto');