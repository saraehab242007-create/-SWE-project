<?php

require_once dirname(__DIR__) . '/models/TraineeAdminModel.php';

class AdminTraineeController extends Controller
{
    public function __construct()
    {
        $this->requireRole([1]);
    }

    public function index()
    {
        $this->view('admin/trainees', [
            'trainees' => (new TraineeAdminModel())->getAllTrainees(),
        ]);
    }
}