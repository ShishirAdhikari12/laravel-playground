<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\GreetingService;
use App\Services\PaymentService;
use App\Services\StudentDetailsService;

class StudentController extends Controller
{
    protected $payment;
    public $service;

    public function __construct(GreetingService $greetingService)
    {
        $this->service = $greetingService;
    }    

    public function sayGreetToUser()
    {
        // $greetService = new GreetingService();

        return $this->service->greet("Ram");
    }

    public function sayFarewellToUser()
    {
        // $greetService = new GreetingService();

        return $this->service->farewell("Hari");
    }

    public function studentDetails(StudentDetailsService $request, $student)
    {
        return $request->getStudentDetails($student);
    }

    
    public function checkout()
    {
        $this->payment = new PaymentService();
        
        return $this->payment->processPayment();
    }


}
