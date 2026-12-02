<?php

namespace App\Services;

class GreetingService
{
    public $nameService;

    public function __construct(NameService $nameService){
        $this->nameService = $nameService;
    }
    
    public function greet($name)
    {
        return $this->nameService->getName($name);
    }
    public function farewell($name)
    {
        return "Goodbye, $name!";
    }
}