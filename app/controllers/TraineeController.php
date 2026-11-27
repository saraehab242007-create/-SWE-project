<?php

require_once dirname(__DIR__) . '/models/TraineeModel.php';

class TraineeController extends Controller
{
    private $model;

    public function __construct()
    {
        $this->requireRole([3]);
        $this->model = new TraineeModel();
    }

    private function getLoggedInTrainee()
    {
        $userId = 0;
        if (isset($_SESSION['user_id'])) {
            $userId = $_SESSION['user_id'];
        }
        return $this->model->getTraineeByUserId($userId);
    }

    public function index()
    {
        $this->dashboard();
    }

    public function dashboard()
    {
        $trainee = $this->getLoggedInTrainee();
        $qualifiedCount = 0;
        $enrolledCount = 0;
        $nextClass = 'No classes yet';

        if ($trainee) {
            $traineeId = $trainee['trainees_id'];
            $tierId = $trainee['tier_id'];

            $offeringsResult = $this->model->getAllOfferings();
            while ($course = $offeringsResult->fetch()) {
                $isEnrolled = $this->model->isEnrolled($traineeId, $course['offering_id']);
                if ($course['tier_id'] <= $tierId && $isEnrolled == false) {
                    $qualifiedCount = $qualifiedCount + 1;
                }
            }

            $enrolledResult = $this->model->getEnrolledOfferings($traineeId);
            while ($row = $enrolledResult->fetch()) {
                if ($enrolledCount == 0) {
                    $nextClass = $row['day_of_week'] . ' ' . $row['start_time'];
                }
                $enrolledCount = $enrolledCount + 1;
            }
        }

        $this->view('trainee/dashboard', [
            'trainee'        => $trainee,
            'qualifiedCount' => $qualifiedCount,
            'enrolledCount'  => $enrolledCount,
            'nextClass'      => $nextClass,
        ]);
    }

    public function courses()
    {
        $trainee = $this->getLoggedInTrainee();
        $traineeTierId = 0;
        $traineeId = 0;

        if ($trainee) {
            $traineeTierId = $trainee['tier_id'];
            $traineeId = $trainee['trainees_id'];
        }

        $result = $this->model->getAllOfferingsWithStatus($traineeId);

        $errorMessage = '';
        if (isset($_SESSION['enroll_error'])) {
            $errorMessage = $_SESSION['enroll_error'];
            unset($_SESSION['enroll_error']);
        }

        $this->view('trainee/courses', [
            'traineeTierId' => $traineeTierId,
            'result'        => $result,
            'errorMessage'  => $errorMessage,
        ]);
    }

    public function enroll()
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            header('Location: /my-app/public/trainee/courses');
            exit;
        }

        $trainee = $this->getLoggedInTrainee();
        $offeringId = 0;
        if (isset($_POST['offering_id'])) {
            $offeringId = $_POST['offering_id'];
        }

        $offering = $this->model->getOfferingById($offeringId);

        if (!$trainee || !$offering) {
            $_SESSION['enroll_error'] = 'Invalid course or trainee profile.';
            header('Location: /my-app/public/trainee/courses');
            exit;
        }

        $traineeId = $trainee['trainees_id'];

        if ($offering['tier_id'] > $trainee['tier_id']) {
            $_SESSION['enroll_error'] = 'Locked: Your current level is ' . $trainee['tier_name'] . '.';
            header('Location: /my-app/public/trainee/courses');
            exit;
        }

        if ($this->model->isEnrolled($traineeId, $offeringId)) {
            $_SESSION['enroll_error'] = 'You are already enrolled in ' . $offering['module_name'] . '.';
            header('Location: /my-app/public/trainee/courses');
            exit;
        }

        if ($this->model->hasScheduleConflict($traineeId, $offering['day_of_week'], $offering['start_time'])) {
            $_SESSION['enroll_error'] = 'Schedule Conflict! You already have a class on ' . $offering['day_of_week'] . ' at ' . $offering['start_time'] . '.';
            header('Location: /my-app/public/trainee/courses');
            exit;
        }

        $this->model->enrollTrainee($traineeId, $offeringId);
        header('Location: /my-app/public/trainee/timetable');
        exit;
    }

    public function timetable()
    {
        $trainee = $this->getLoggedInTrainee();
        $enrolledResult = null;

        if ($trainee) {
            $enrolledResult = $this->model->getEnrolledOfferings($trainee['trainees_id']);
        }

        $this->view('trainee/timetable', [
            'enrolledResult' => $enrolledResult,
        ]);
    }
}