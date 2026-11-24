<?php

class TraineeController extends Controller
{
    public function __construct()
    {
        $this->requireRole([3]);
    }

    public function index()
    {
        $this->view('trainee/dashboard');
    }
}