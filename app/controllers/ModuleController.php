<?php

class ModuleController extends Controller
{
    public function __construct()
    {
        $this->requireRole([1]);
    }

    public function index()
    {
        // Later: load from the database through a ModuleModel
        $this->view('admin/modules', ['modules' => [], 'tiers' => []]);
    }
}