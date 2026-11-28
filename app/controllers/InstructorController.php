<?php

require_once dirname(__DIR__) . '/models/InstructorPortalModel.php';
require_once dirname(__DIR__) . '/models/UserModel.php';

class InstructorController extends Controller
{
    private const MIME = [
        'pdf'  => 'application/pdf',
        'doc'  => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'txt'  => 'text/plain',
    ];

    private InstructorPortalModel $model;
    private array $instructor;

    public function __construct()
    {
        $this->requireRole([2]);   // 2 = Instructor
        $this->model = new InstructorPortalModel();

        $instructor = $this->model->getByUserId((int) $_SESSION['user_id']);

        if (!$instructor) {
            http_response_code(403);
            exit('Your instructor profile was not found. Please contact the admin.');
        }

        $this->instructor = $instructor;

        // Show the real name in the sidebar
        $_SESSION['user_name'] = trim($instructor['title'] . ' ' . $instructor['first_name'] . ' ' . $instructor['last_name']);
    }

    private function id(): int
    {
        return (int) $this->instructor['instructor_id'];
    }

    // ---- Pages ----

    public function index()
    {
        $courses = $this->model->getCourses($this->id());

        $trainees = 0;
        $withQuestion = 0;
        $pending = 0;

        foreach ($courses as $c) {
            $trainees += (int) $c['trainee_count'];
            if ($c['assignment_id'] !== null) {
                $withQuestion++;
            }
            $pending += (int) $c['submitted_count'] - (int) $c['graded_count'];
        }

        $this->view('instructor/dashboard', [
            'instructor'   => $this->instructor,
            'courses'      => $courses,
            'traineeCount' => $trainees,
            'withQuestion' => $withQuestion,
            'pending'      => $pending,
        ]);
    }

    public function courses()
    {
        $this->view('instructor/courses', [
            'courses' => $this->model->getCourses($this->id()),
        ]);
    }

    public function question()
    {
        $courses = $this->model->getCourses($this->id());
        $course  = $this->pickCourse($courses, (int) ($_POST['course_id'] ?? $_GET['course'] ?? 0));

        if ($course && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $text = trim($_POST['question'] ?? '');

            if ($text === '') {
                $this->back('/instructor/question?course=' . $course['offering_id'], null, 'Enter the question.');
            }
            if (mb_strlen($text) > 2000) {
                $this->back('/instructor/question?course=' . $course['offering_id'], null, 'Use 2000 characters or fewer.');
            }

            try {
                $this->model->saveQuestion((int) $course['offering_id'], $text);
            } catch (PDOException $e) {
                error_log('Save question failed: ' . $e->getMessage());
                $this->back('/instructor/question?course=' . $course['offering_id'], null, 'Could not save the question, please try again.');
            }

            $this->back('/instructor/question?course=' . $course['offering_id'], 'Question saved.');
        }

        [$notice, $error] = $this->flash();

        $this->view('instructor/question', [
            'courses'  => $courses,
            'course'   => $course,
            'notice'   => $notice,
            'error'    => $error,
        ]);
    }

    public function gradebook()
    {
        $courses = $this->model->getCourses($this->id());
        $course  = $this->pickCourse($courses, (int) ($_POST['course_id'] ?? $_GET['course'] ?? 0));

        if ($course && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveGrades($course);
        }

        [$notice, $error] = $this->flash();

        $this->view('instructor/gradebook', [
            'courses'     => $courses,
            'course'      => $course,
            'submissions' => $course ? $this->model->getSubmissions((int) $course['offering_id']) : [],
            'notice'      => $notice,
            'error'       => $error,
        ]);
    }

    // Download a trainee's answer file (only for this instructor's own courses)
    public function download($submissionId = 0)
    {
        $stored = $this->model->getSubmissionFile($this->id(), (int) $submissionId);

        if ($stored === false || $stored === null || $stored === '') {
            http_response_code(404);
            exit('File not found.');
        }

        $path = dirname(__DIR__, 2) . '/storage/answers/' . basename($stored);

        if (!is_file($path)) {
            http_response_code(404);
            exit('File not found.');
        }

        $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $name = answer_name($stored);

        header('Content-Type: ' . (self::MIME[$ext] ?? 'application/octet-stream'));
        header('Content-Length: ' . filesize($path));
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $name) . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    public function profile()
    {
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current = $_POST['current_password'] ?? '';
            $new     = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            $users = new UserModel();
            $user  = $users->findById((int) $_SESSION['user_id']);

            if (!$user || !password_verify($current, $user['password_hash'])) {
                $errors['current_password'] = 'Current password is incorrect.';
            }
            if (strlen($new) < 8) {
                $errors['new_password'] = 'Use at least 8 characters.';
            }
            if ($new !== $confirm) {
                $errors['confirm_password'] = 'Passwords do not match.';
            }

            if (!$errors) {
                $users->updatePassword((int) $_SESSION['user_id'], $new);
                $this->back('/instructor/profile', 'Password updated.');
            }
        }

        $courses  = $this->model->getCourses($this->id());
        $trainees = array_sum(array_map(fn($c) => (int) $c['trainee_count'], $courses));

        [$notice, $error] = $this->flash();

        $this->view('instructor/profile', [
            'instructor'   => $this->instructor,
            'courseCount'  => count($courses),
            'traineeCount' => $trainees,
            'errors'       => $errors,
            'notice'       => $notice,
            'error'        => $error,
        ]);
    }

    // ---- helpers ----

    private function saveGrades(array $course): void
    {
        $back = '/instructor/gradebook?course=' . $course['offering_id'];

        // Only submissions that belong to this course can be graded
        $allowed = [];
        foreach ($this->model->getSubmissions((int) $course['offering_id']) as $s) {
            if ($s['submission_id'] !== null) {
                $allowed[(int) $s['submission_id']] = true;
            }
        }

        $grades = $_POST['grade'] ?? [];
        $toSave = [];

        foreach ($grades as $submissionId => $value) {
            $value = trim((string) $value);

            if ($value === '' || !isset($allowed[(int) $submissionId])) {
                continue;
            }
            if (!ctype_digit($value) || (int) $value > 100) {
                $this->back($back, null, 'Grades must be whole numbers from 0 to 100.');
            }

            $toSave[(int) $submissionId] = (int) $value;
        }

        try {
            foreach ($toSave as $submissionId => $grade) {
                $this->model->updateGrade($submissionId, $grade);
            }
        } catch (PDOException $e) {
            error_log('Save grades failed: ' . $e->getMessage());
            $this->back($back, null, 'Could not save the grades, please try again.');
        }

        $this->back($back, 'Grades saved.');
    }

    // The requested course if it is one of this instructor's, otherwise the first one
    private function pickCourse(array $courses, int $offeringId): array|false
    {
        foreach ($courses as $c) {
            if ((int) $c['offering_id'] === $offeringId) {
                return $c;
            }
        }

        return $courses[0] ?? false;
    }

    private function flash(): array
    {
        $notice = $_SESSION['flash_ok'] ?? '';
        $error  = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_ok'], $_SESSION['flash_error']);

        return [$notice, $error];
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