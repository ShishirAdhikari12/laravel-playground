<?php

namespace App\Services;

class StudentDetailsService
{
    /**
     * Create a new class instance.
     */
    public function getStudentDetails($name)
    {
        return "Student Details: Name='$name', Age=Unknown";
    }
}
