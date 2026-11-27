<?php

require_once dirname(__DIR__) . '/models/TraineeAdminModel.php';

class AdminTraineeController extends Controller
{
    private TraineeAdminModel $model;

    public function __construct()
    {
        $this->requireRole([1]);
        $this->model = new TraineeAdminModel();
    }

    public function index()
    {
        $this->view('admin/trainees', [
            'trainees' => $this->model->getAllTrainees(),
        ]);
    }
}