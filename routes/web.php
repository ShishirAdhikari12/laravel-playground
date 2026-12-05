<?php

use App\Contracts\PaymentService;
use App\Http\Controllers\StudentController;
use App\Services\ProductCounter;
use App\Services\ProductService;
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

Route::get('/counter', function () {
    $counter1 = app(ProductCounter::class);
    $counter1->increment();
    $counter2 = app(ProductCounter::class);

    return [
        'Counter 1' => $counter1->count,
        'Counter 2' => $counter2->count,
    ]; // the both objects are the same instance of ProductCounter class, so the count will be the same for both counters
});


Route::get('/products', function (ProductService $service) {
    return [
        "Products" => $service->getProducts(),
        "Users" => $service->getUsers()
    ];
});

