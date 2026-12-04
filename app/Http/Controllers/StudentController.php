<?php

namespace App\Http\Controllers;

use App\Contracts\NotificationService;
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

        // $greetService = app(GreetingService::class);
        // return $greetService->greet("Hare");

        return $this->service->greet("Ram");
    }

    public function sayFarewellToUser()
    {
        // $greetService = new GreetingService();     // PHP will make the object

        // $greetService = app(GreetingService::class);
        // return $greetService->farewell("Hare");          // Service container will create it

        return $this->service->farewell("Hari");
    }

    public function studentDetails(StudentDetailsService $request, $student)
    {
        return $request->getStudentDetails($student);
    }


    public function checkout()
    {
        // $this->payment = new PaymentService();
        $this->payment = app(PaymentService::class);

        return $this->payment->processPayment();
    }


    public function notify(NotificationService $notificationService, $message="Hello world!")
    {
        return $notificationService->send($message);
    }


}
