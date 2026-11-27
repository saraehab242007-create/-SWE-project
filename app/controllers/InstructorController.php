<?php

require_once dirname(__DIR__) . '/models/UserModel.php';

class InstructorController extends Controller
{
    public function __construct()
    {
        $this->requireRole([2]);   // 2 = Instructor
    }

    // ---- SAMPLE DATA: replace with database models later ----
    private function sampleInstructor(): array
    {
        return [
            'first_name' => 'Ahmed', 'last_name' => 'Hassan',
            'title' => 'Dr. (PhD)', 'gender' => 'Male',
            'national_id' => '**********4821', 'dob' => '14 Mar 1984',
            'department' => 'Programming', 'username' => 'ahmed.hassan',
            'active' => true,
        ];
    }

    private function sampleCourses(): array
    {
        return [
            1 => ['id' => 1, 'name' => 'Communication Skills', 'code' => 'M101', 'tier' => 1,
                  'schedule' => 'Mon 10:00–12:00', 'room' => 'Room A1', 'trainees' => 24,
                  'term' => 'Fall 2025', 'question' => 'Describe a situation where clear communication changed a result at work, and explain the techniques you applied.',
                  'submitted' => 18, 'graded' => 6],
            2 => ['id' => 2, 'name' => 'Problem Solving', 'code' => 'M102', 'tier' => 1,
                  'schedule' => 'Wed 12:00–14:00', 'room' => 'Room B2', 'trainees' => 22,
                  'term' => 'Fall 2025', 'question' => '', 'submitted' => 0, 'graded' => 0],
            3 => ['id' => 3, 'name' => 'Leadership Basics', 'code' => 'M201', 'tier' => 2,
                  'schedule' => 'Thu 10:00–12:00', 'room' => 'Room A3', 'trainees' => 20,
                  'term' => 'Fall 2025', 'question' => 'Explain one leadership style and when you would use it.',
                  'submitted' => 10, 'graded' => 4],
        ];
    }

    private function sampleSubmissions(): array
    {
        return [
            ['id' => 1, 'name' => 'Sara Ali',      'submitted' => '12 Nov', 'file' => 'sara_answer.pdf',  'grade' => 92],
            ['id' => 2, 'name' => 'Omar Khaled',   'submitted' => '13 Nov', 'file' => 'omar_answer.docx', 'grade' => 85],
            ['id' => 3, 'name' => 'Mona Said',     'submitted' => '14 Nov', 'file' => 'mona_answer.pdf',  'grade' => null],
            ['id' => 4, 'name' => 'Youssef Adel',  'submitted' => '',       'file' => '',                 'grade' => null],
        ];
    }

    // ---- Pages ----

    public function index()
    {
        $courses = $this->sampleCourses();
        $instructor = $this->sampleInstructor();

        $withQuestion = count(array_filter($courses, fn($c) => $c['question'] !== ''));
        $pending = array_sum(array_map(fn($c) => $c['submitted'] - $c['graded'], $courses));

        $this->view('instructor/dashboard', [
            'instructor'   => $instructor,
            'courses'      => $courses,
            'traineeCount' => array_sum(array_column($courses, 'trainees')),
            'withQuestion' => $withQuestion,
            'pending'      => $pending,
        ]);
    }

    public function courses()
    {
        $this->view('instructor/courses', ['courses' => $this->sampleCourses()]);
    }

    public function question()
    {
        $courses  = $this->sampleCourses();
        $courseId = (int) ($_POST['course_id'] ?? $_GET['course'] ?? 1);
        if (!isset($courses[$courseId])) {
            $courseId = array_key_first($courses);
        }

        $errors = [];
        $notice = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $text = trim($_POST['question'] ?? '');

            if ($text === '') {
                $errors['question'] = 'Enter the question.';
            } else {
                // TODO: save to the database (one question per course, replace if it exists)
                $courses[$courseId]['question'] = $text;
                $notice = 'Question saved. (Not stored yet: the database is not connected.)';
            }
        }

        $this->view('instructor/question', [
            'courses'  => $courses,
            'courseId' => $courseId,
            'course'   => $courses[$courseId],
            'errors'   => $errors,
            'notice'   => $notice,
        ]);
    }

    public function gradebook()
    {
        $courses  = $this->sampleCourses();
        $courseId = (int) ($_POST['course_id'] ?? $_GET['course'] ?? 1);
        if (!isset($courses[$courseId])) {
            $courseId = array_key_first($courses);
        }

        $submissions = $this->sampleSubmissions();
        $errors = [];
        $notice = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $grades = $_POST['grade'] ?? [];

            foreach ($submissions as &$s) {
                $v = trim((string) ($grades[$s['id']] ?? ''));

                if ($s['file'] === '' || $v === '') {
                    continue;
                }
                if (!ctype_digit($v) || (int) $v > 100) {
                    $errors[$s['id']] = 'Use a whole number from 0 to 100.';
                    continue;
                }
                $s['grade'] = (int) $v;
            }
            unset($s);

            if (!$errors) {
                // TODO: save grades to the database
                $notice = 'Grades saved. (Not stored yet: the database is not connected.)';
            }
        }

        $this->view('instructor/gradebook', [
            'courses'     => $courses,
            'courseId'    => $courseId,
            'course'      => $courses[$courseId],
            'submissions' => $submissions,
            'errors'      => $errors,
            'notice'      => $notice,
        ]);
    }

    public function profile()
    {
        $instructor = $this->sampleInstructor();
        $courses    = $this->sampleCourses();
        $errors = [];
        $notice = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current = $_POST['current_password'] ?? '';
            $new     = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            $model = new UserModel();
            $user  = $model->findById((int) $_SESSION['user_id']);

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
                $model->updatePassword((int) $_SESSION['user_id'], $new);
                $notice = 'Password updated.';
            }
        }

        $this->view('instructor/profile', [
            'instructor'   => $instructor,
            'courseCount'  => count($courses),
            'traineeCount' => array_sum(array_column($courses, 'trainees')),
            'errors'       => $errors,
            'notice'       => $notice,
        ]);
    }
}
