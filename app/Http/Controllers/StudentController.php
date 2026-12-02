<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\GreetingService;

class StudentController extends Controller
{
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


}
