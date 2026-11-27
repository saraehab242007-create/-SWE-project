<?php

class ModuleController extends Controller
{
    public function __construct()
    {
        $this->requireRole([1]);
    }

    public function index()
    {
       
        $this->view('admin/modules', ['modules' => [], 'tiers' => []]);
    }
}