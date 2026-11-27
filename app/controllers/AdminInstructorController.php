<?php

class AdminInstructorController extends Controller
{
    public function __construct()
    {
        $this->requireRole([1]);
    }

    public function index()
    {
       
        $this->view('admin/instructors', ['instructors' => []]);
    }

    public function create()
    {
        $this->view('admin/instructor-form', ['instructor' => null, 'errors' => []]);
    }

    public function edit($id = null)
    {
     
        $this->view('admin/instructor-form', ['instructor' => null, 'errors' => [], 'id' => $id]);
    }
}