<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/greet', [StudentController::class, 'sayGreetToUser'])->name('greet');
Route::get('/farewell', [StudentController::class, 'sayFarewellToUser'])->name('farewell');

