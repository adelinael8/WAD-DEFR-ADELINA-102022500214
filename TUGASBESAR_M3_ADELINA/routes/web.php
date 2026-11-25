<?php

use App\Http\Controllers\AlatController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('alat.index'));
Route::resource('alat', AlatController::class);
