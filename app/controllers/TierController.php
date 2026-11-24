<?php

class TierController extends Controller
{
    public function __construct()
    {
        $this->requireRole([1]);
    }

    public function index()
    {
        // Later: load from the database through a TierModel
        $this->view('admin/tiers', ['tiers' => []]);
    }
}