<?php

class InstructorController extends Controller
{
    public function __construct()
    {
        $this->requireRole([2]);   // instructor role id
    }

    public function index()
    {
        // Adjust to your actual file in app/views/instructor/
        $this->view('instructor/dashboard');
    }
}