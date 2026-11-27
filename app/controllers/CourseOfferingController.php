<?php

require_once dirname(__DIR__) . '/models/CourseOfferingModel.php';

class CourseOfferingController extends Controller
{
    private const DAYS = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'];

    // Fixed 2-hour time slots
    private const TIME_SLOTS = [
        '08:00:00' => '08:00 - 10:00',
        '10:00:00' => '10:00 - 12:00',
        '12:00:00' => '12:00 - 14:00',
        '14:00:00' => '14:00 - 16:00',
        '16:00:00' => '16:00 - 18:00',
    ];

    private CourseOfferingModel $model;

    public function __construct()
    {
        $this->requireRole([1]);
        $this->model = new CourseOfferingModel();
    }

    // Master Schedule / Course Table view
    public function index()
    {
        $notice = $_SESSION['flash_ok'] ?? '';
        unset($_SESSION['flash_ok']);

        $this->view('admin/offerings', [
            'offerings' => $this->model->getAllScheduled(),
            'notice'    => $notice,
        ]);
    }

    // Create Course Offering Form
    public function create()
    {
        $old    = $_SESSION['old_offering'] ?? [];
        $errors = $_SESSION['errors_offering'] ?? [];
        unset($_SESSION['old_offering'], $_SESSION['errors_offering']);

        $this->view('admin/offering-form', [
            'modules'     => $this->model->getModules(),
            'instructors' => $this->model->getInstructors(),
            'rooms'       => $this->model->getRooms(),
            'days'        => self::DAYS,
            'slots'       => self::TIME_SLOTS,
            'old'         => $old,
            'errors'      => $errors,
        ]);
    }

    // Save Course Offering
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/course-offering/create');
            exit;
        }

        $data = [
            'module_id'     => (int) ($_POST['module_id'] ?? 0),
            'instructor_id' => (int) ($_POST['instructor_id'] ?? 0),
            'room_id'       => (int) ($_POST['room_id'] ?? 0),
            'day_of_week'   => trim($_POST['day_of_week'] ?? ''),
            'start_time'    => trim($_POST['start_time'] ?? ''),
        ];

        $errors = [];

        if ($data['module_id'] <= 0) {
            $errors['module_id'] = 'Please select a module.';
        }
        if ($data['instructor_id'] <= 0) {
            $errors['instructor_id'] = 'Please select an instructor.';
        }
        if ($data['room_id'] <= 0) {
            $errors['room_id'] = 'Please select a room.';
        }
        if (!in_array($data['day_of_week'], self::DAYS, true)) {
            $errors['day_of_week'] = 'Please select a valid day.';
        }
        if (!array_key_exists($data['start_time'], self::TIME_SLOTS)) {
            $errors['start_time'] = 'Please select a valid 2-hour time slot.';
        }

        if (!$errors) {
            $conflicts = $this->model->hasConflict(
                $data['day_of_week'],
                $data['start_time'],
                $data['room_id'],
                $data['instructor_id']
            );
            $errors = array_merge($errors, $conflicts);
        }

        if ($errors) {
            $_SESSION['errors_offering'] = $errors;
            $_SESSION['old_offering'] = $data;
            header('Location: ' . BASE_URL . '/course-offering/create');
            exit;
        }

        try {
            $this->model->create($data);
        } catch (PDOException $e) {
            error_log('Create course offering failed: ' . $e->getMessage());
            $_SESSION['errors_offering'] = ['room_id' => 'Could not save course offering. Please try again.'];
            $_SESSION['old_offering'] = $data;
            header('Location: ' . BASE_URL . '/course-offering/create');
            exit;
        }

        $_SESSION['flash_ok'] = 'Course offering scheduled successfully.';
        header('Location: ' . BASE_URL . '/course-offering');
        exit;
    }
}