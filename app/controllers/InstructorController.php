<?php

class InstructorController extends Controller
{
    public function __construct()
    {
        $this->requireRole([2]);
    }

    public function index()
    {
        $this->view('instructor/dashboard');
    }
}