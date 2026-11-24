<?php

class AdminInstructorController extends Controller
{
    public function __construct()
    {
        $this->requireRole([1]);
    }

    public function index()
    {
        // Later: load from the database through an InstructorModel
        $this->view('admin/instructors', ['instructors' => []]);
    }

    public function create()
    {
        $this->view('admin/instructor-form', ['instructor' => null, 'errors' => []]);
    }

    public function edit($id = null)
    {
        // Later: load the instructor with this id
        $this->view('admin/instructor-form', ['instructor' => null, 'errors' => [], 'id' => $id]);
    }
}