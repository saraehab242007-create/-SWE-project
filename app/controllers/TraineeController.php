<?php

class TraineeController extends Controller
{
    public function __construct()
    {
        $this->requireRole([3]);   // trainee role id
    }

    public function index()
    {
        // Adjust to your actual file in app/views/trainee/
        $this->view('trainee/dashboard');
    }
}