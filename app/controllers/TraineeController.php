<?php

require_once dirname(__DIR__) . '/models/TraineeModel.php';

class TraineeController extends Controller
{
    private const MAX_UPLOAD_BYTES = 2097152;   // 2 MB (XAMPP's default PHP limit)
    private const ALLOWED_EXT      = ['pdf', 'doc', 'docx', 'txt'];
    private const DAY_NUMBER       = [
        'Sunday' => 0, 'Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3,
        'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6,
    ];

    private TraineeModel $model;
    private array $trainee;

    public function __construct()
    {
        $this->requireRole([3]);
        $this->model = new TraineeModel();

        $trainee = $this->model->getTraineeByUserId((int) $_SESSION['user_id']);

        if (!$trainee) {
            http_response_code(403);
            exit('Your trainee profile was not found. Please contact the admin.');
        }

        $this->trainee = $trainee;
    }

    public function index()
    {
        $this->dashboard();
    }

    public function dashboard()
    {
        $id     = (int) $this->trainee['trainees_id'];
        $tierId = (int) $this->trainee['tier_id'];

        $openCount = 0;
        foreach ($this->model->getOfferings($id) as $course) {
            if (!$course['is_enrolled'] && (int) $course['tier_id'] <= $tierId) {
                $openCount++;
            }
        }

        $enrolled = $this->model->getEnrolled($id);

        $toSubmit = 0;
        foreach ($this->model->getAnswerRows($id) as $row) {
            if ($row['question_text'] !== null && $row['submission_id'] === null) {
                $toSubmit++;
            }
        }

        $this->view('trainee/dashboard', [
            'trainee'   => $this->trainee,
            'openCount' => $openCount,
            'enrolled'  => $enrolled,
            'toSubmit'  => $toSubmit,
            'nextClass' => $this->nextClass($enrolled),
        ]);
    }

    public function courses()
    {
        [$notice, $error] = $this->flash();

        $this->view('trainee/courses', [
            'trainee' => $this->trainee,
            'courses' => $this->model->getOfferings((int) $this->trainee['trainees_id']),
            'notice'  => $notice,
            'error'   => $error,
        ]);
    }

    public function enroll()
    {
        $this->requirePost('/trainee/courses');

        $traineeId  = (int) $this->trainee['trainees_id'];
        $offeringId = (int) ($_POST['offering_id'] ?? 0);
        $offering   = $offeringId > 0 ? $this->model->getOfferingById($offeringId) : false;

        if (!$offering) {
            $this->back('/trainee/courses', null, 'Invalid course.');
        }

        if ((int) $offering['tier_id'] > (int) $this->trainee['tier_id']) {
            $this->back('/trainee/courses', null, 'Locked: your current level is ' . $this->trainee['tier_name'] . '.');
        }

        if ($this->model->isEnrolled($traineeId, $offeringId)) {
            $this->back('/trainee/courses', null, 'You are already enrolled in ' . $offering['module_name'] . '.');
        }

        if ($this->model->hasScheduleConflict($traineeId, $offering['day_of_week'], $offering['start_time'])) {
            $this->back(
                '/trainee/courses',
                null,
                'Schedule conflict: you already have a class on ' . $offering['day_of_week']
                . ' that overlaps ' . substr($offering['start_time'], 0, 5) . '.'
            );
        }

        try {
            $this->model->enroll($traineeId, $offeringId);
        } catch (PDOException $e) {
            error_log('Enroll failed: ' . $e->getMessage());
            $this->back('/trainee/courses', null, 'Could not enroll, please try again.');
        }

        $this->back('/trainee/timetable', 'You are now enrolled in ' . $offering['module_name'] . '.');
    }

    public function timetable()
    {
        [$notice, $error] = $this->flash();

        $this->view('trainee/timetable', [
            'classes' => $this->model->getEnrolled((int) $this->trainee['trainees_id']),
            'notice'  => $notice,
            'error'   => $error,
        ]);
    }

    public function answers()
    {
        [$notice, $error] = $this->flash();

        $this->view('trainee/answers', [
            'rows'   => $this->model->getAnswerRows((int) $this->trainee['trainees_id']),
            'notice' => $notice,
            'error'  => $error,
        ]);
    }

    public function upload()
    {
        $this->requirePost('/trainee/answers');

        $traineeId    = (int) $this->trainee['trainees_id'];
        $enrollmentId = (int) ($_POST['enrollment_id'] ?? 0);
        $row = $enrollmentId > 0 ? $this->model->getAnswerRow($traineeId, $enrollmentId) : false;

        if (!$row || $row['assignment_id'] === null) {
            $this->back('/trainee/answers', null, 'Invalid course, or no question has been added yet.');
        }

        if ($row['grade'] !== null) {
            $this->back('/trainee/answers', null, 'This answer has already been graded and cannot be changed.');
        }

        $file = $_FILES['answer_file'] ?? null;

        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            $tooBig = in_array($file['error'] ?? 0, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true);
            $this->back('/trainee/answers', null, $tooBig ? 'The file is too large (max 2 MB).' : 'Choose a file to upload.');
        }

        if ($file['size'] > self::MAX_UPLOAD_BYTES) {
            $this->back('/trainee/answers', null, 'The file is too large (max 2 MB).');
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, self::ALLOWED_EXT, true)) {
            $this->back('/trainee/answers', null, 'Allowed file types: PDF, DOC, DOCX, TXT.');
        }

        $dir = dirname(__DIR__, 2) . '/storage/answers';

        if (!is_dir($dir) && !mkdir($dir, 0775, true)) {
            $this->back('/trainee/answers', null, 'Could not store the file. Please contact the admin.');
        }

        // Stored as "<random>_<original name>" so the original name can be shown later
        $base   = pathinfo($file['name'], PATHINFO_FILENAME);
        $safe   = substr(preg_replace('/[^A-Za-z0-9_-]/', '_', $base), 0, 80);
        $stored = bin2hex(random_bytes(8)) . '_' . ($safe !== '' ? $safe : 'answer') . '.' . $ext;

        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $stored)) {
            $this->back('/trainee/answers', null, 'Could not store the file. Please try again.');
        }

        try {
            $this->model->saveSubmission((int) $row['assignment_id'], $traineeId, $stored);
        } catch (PDOException $e) {
            error_log('Save answer failed: ' . $e->getMessage());
            @unlink($dir . '/' . $stored);
            $this->back('/trainee/answers', null, 'Could not save your answer, please try again.');
        }

        // Replaced an earlier upload: remove the old file
        if (!empty($row['file_path'])) {
            @unlink($dir . '/' . basename($row['file_path']));
        }

        $this->back('/trainee/answers', 'Your answer was uploaded.');
    }

    public function transcript()
    {
        $this->view('trainee/transcript', [
            'trainee' => $this->trainee,
            'rows'    => $this->model->getTranscript((int) $this->trainee['trainees_id']),
        ]);
    }

    // ---- helpers ----

    // Next upcoming class this week, e.g. "Monday 11:00"
    private function nextClass(array $classes): string
    {
        if (!$classes) {
            return 'No classes yet';
        }

        $now   = (int) date('w') * 1440 + (int) date('G') * 60 + (int) date('i');
        $best  = null;
        $first = null;

        foreach ($classes as $c) {
            $day   = self::DAY_NUMBER[$c['day_of_week']] ?? 0;
            $min   = $day * 1440 + (int) substr($c['start_time'], 0, 2) * 60 + (int) substr($c['start_time'], 3, 2);
            $label = $c['day_of_week'] . ' ' . substr($c['start_time'], 0, 5);

            if ($first === null || $min < $first[0]) {
                $first = [$min, $label];
            }
            if ($min >= $now && ($best === null || $min < $best[0])) {
                $best = [$min, $label];
            }
        }

        return ($best ?? $first)[1];
    }

    private function flash(): array
    {
        $notice = $_SESSION['flash_ok'] ?? '';
        $error  = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_ok'], $_SESSION['flash_error']);

        return [$notice, $error];
    }

    private function requirePost(string $backTo): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->back($backTo);
        }
    }

    private function back(string $path, ?string $ok = null, ?string $error = null): void
    {
        if ($ok !== null) {
            $_SESSION['flash_ok'] = $ok;
        }
        if ($error !== null) {
            $_SESSION['flash_error'] = $error;
        }

        header('Location: ' . BASE_URL . $path);
        exit;
    }
}