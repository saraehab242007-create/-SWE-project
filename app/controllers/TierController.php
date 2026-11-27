<?php

class TierController extends Controller
{
    public function __construct()
    {
        $this->requireRole([1]);
    }

    public function index()
    {
        
        $this->view('admin/tiers', ['tiers' => []]);
    }
}