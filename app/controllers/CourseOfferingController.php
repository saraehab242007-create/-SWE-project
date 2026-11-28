<?php

require_once dirname(__DIR__) . '/models/CourseOfferingModel.php';

class CourseOfferingController extends Controller
{
    private const DAYS = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday'];

    private const SLOTS = [
        '09:00:00' => '09:00 - 11:00',
        '11:00:00' => '11:00 - 13:00',
        '13:00:00' => '13:00 - 15:00',
    ];

    private CourseOfferingModel $model;

    public function __construct()
    {
        $this->requireRole([1]);
        $this->model = new CourseOfferingModel();
    }

    // Master schedule
    public function index()
    {
        $notice = $_SESSION['flash'] ?? '';
        unset($_SESSION['flash']);

        $this->view('admin/offerings', [
            'offerings' => $this->model->getAllScheduled(),
            'notice'    => $notice,
        ]);
    }

    public function create()
    {
        $old    = $_SESSION['old'] ?? [];
        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['old'], $_SESSION['errors']);

        $this->view('admin/offering-form', [
            'modules'     => $this->model->getModules(),
            'instructors' => $this->model->getInstructors(),
            'rooms'       => $this->model->getRooms(),
            'days'        => self::DAYS,
            'slots'       => self::SLOTS,
            'old'         => $old,
            'errors'      => $errors,
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/course-offering');
        }

        $data = [
            'module_id'     => (int) ($_POST['module_id'] ?? 0),
            'instructor_id' => (int) ($_POST['instructor_id'] ?? 0),
            'room_id'       => (int) ($_POST['room_id'] ?? 0),
            'day_of_week'   => $_POST['day_of_week'] ?? '',
            'start_time'    => $_POST['start_time'] ?? '',
        ];

        $errors = [];

        if (!in_array($data['module_id'], array_column($this->model->getModules(), 'module_id'), false)) {
            $errors['module_id'] = 'Choose a module.';
        }
        if (!in_array($data['instructor_id'], array_column($this->model->getInstructors(), 'instructor_id'), false)) {
            $errors['instructor_id'] = 'Choose an instructor.';
        }
        if (!in_array($data['room_id'], array_column($this->model->getRooms(), 'room_id'), false)) {
            $errors['room_id'] = 'Choose a room.';
        }
        if (!in_array($data['day_of_week'], self::DAYS, true)) {
            $errors['day_of_week'] = 'Choose a day.';
        }
        if (!array_key_exists($data['start_time'], self::SLOTS)) {
            $errors['start_time'] = 'Choose a time slot.';
        }

        if (!$errors) {
            $errors = $this->model->hasConflict(
                $data['day_of_week'],
                $data['start_time'],
                $data['room_id'],
                $data['instructor_id']
            );
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = $data;
            $this->redirect('/course-offering/create');
        }

        try {
            $this->model->create($data);
        } catch (PDOException $e) {
            error_log('Create offering failed: ' . $e->getMessage());
            $_SESSION['errors'] = ['module_id' => 'Could not save, please try again.'];
            $_SESSION['old']    = $data;
            $this->redirect('/course-offering/create');
        }

        $_SESSION['flash'] = 'Course offering scheduled successfully.';
        $this->redirect('/course-offering');
    }

    private function redirect(string $path): void
    {
        header('Location: ' . BASE_URL . $path);
        exit;
    }
}