<?php

use App\Contracts\PaymentService;
use App\Http\Controllers\StudentController;
use App\Services\StudentDetailsService;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/greet', [StudentController::class, 'sayGreetToUser'])->name('greet');
Route::get('/farewell', [StudentController::class, 'sayFarewellToUser'])->name('farewell');
Route::get('/studentDetails/{student}', [StudentController::class, 'studentDetails'])->name('studentDetails');
Route::get('/notify', [StudentController::class, 'notify'])->name('notify');

Route::get('/student/{name}', function (StudentDetailsService $studentService, $name) {
    dd($studentService);
    return $studentService->getStudentDetails($name);
});

Route::get('/pay', function (PaymentService $payment) {

    return $payment->pay(500);
});

