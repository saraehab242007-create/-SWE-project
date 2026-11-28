<?php

require_once dirname(__DIR__, 2) . '/config/Database.php';

class InstructorPortalModel
{
    private const ACTIVE    = "('Enrolled', 'Active')";
    private const DAY_ORDER = "FIELD(co.day_of_week, 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday')";

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->connect();
    }

    public function getByUserId(int $userId): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT i.instructor_id, i.users_id, i.first_name, i.last_name, i.title,
                    i.gender, i.national_id, i.date_of_birth, i.department,
                    u.username, u.is_active
             FROM instructors i
             JOIN users u ON u.users_id = i.users_id
             WHERE i.users_id = ?
             LIMIT 1"
        );
        $stmt->execute([$userId]);

        return $stmt->fetch();
    }

    private function courseSelect(): string
    {
        return "SELECT co.offering_id, co.day_of_week, co.start_time, co.end_time,
                       m.module_name, m.module_code, m.term, m.tier_id, t.tier_name,
                       r.room_name,
                       a.assignment_id, a.text_question,
                       (SELECT COUNT(*) FROM enrollments e
                         WHERE e.offering_id = co.offering_id
                           AND e.enrollments_status IN " . self::ACTIVE . ") AS trainee_count,
                       (SELECT COUNT(*) FROM submissions s
                         JOIN enrollments e2 ON e2.trainees_id = s.trainees_id
                                            AND e2.offering_id = co.offering_id
                                            AND e2.enrollments_status IN " . self::ACTIVE . "
                         WHERE s.assignment_id = a.assignment_id) AS submitted_count,
                       (SELECT COUNT(*) FROM submissions s
                         JOIN enrollments e3 ON e3.trainees_id = s.trainees_id
                                            AND e3.offering_id = co.offering_id
                                            AND e3.enrollments_status IN " . self::ACTIVE . "
                         WHERE s.assignment_id = a.assignment_id
                           AND s.grade IS NOT NULL) AS graded_count
                FROM course_offering co
                JOIN modules m ON m.module_id = co.module_id
                JOIN tiers t ON t.tier_id = m.tier_id
                LEFT JOIN room r ON r.room_id = co.room_id
                LEFT JOIN assignments a ON a.offering_id = co.offering_id";
    }

    // Courses the admin assigned to this instructor
    public function getCourses(int $instructorId): array
    {
        $stmt = $this->pdo->prepare(
            $this->courseSelect() . "
             WHERE co.instructor_id = ?
             ORDER BY " . self::DAY_ORDER . ", co.start_time"
        );
        $stmt->execute([$instructorId]);

        return $stmt->fetchAll();
    }

    // One course, only if it belongs to this instructor
    public function getCourse(int $instructorId, int $offeringId): array|false
    {
        $stmt = $this->pdo->prepare(
            $this->courseSelect() . "
             WHERE co.instructor_id = ? AND co.offering_id = ?
             LIMIT 1"
        );
        $stmt->execute([$instructorId, $offeringId]);

        return $stmt->fetch();
    }

    // One question per course: replace if it exists, otherwise add
    public function saveQuestion(int $offeringId, string $text): void
    {
        $stmt = $this->pdo->prepare("SELECT assignment_id FROM assignments WHERE offering_id = ? LIMIT 1");
        $stmt->execute([$offeringId]);
        $existing = $stmt->fetchColumn();

        if ($existing !== false) {
            $this->pdo->prepare("UPDATE assignments SET text_question = ? WHERE assignment_id = ?")
                ->execute([$text, $existing]);
            return;
        }

        $this->pdo->prepare("INSERT INTO assignments (text_question, offering_id) VALUES (?, ?)")
            ->execute([$text, $offeringId]);
    }

    // Enrolled trainees of a course with their answer and grade
    public function getSubmissions(int $offeringId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT tr.trainees_id, tr.trainees_name,
                    s.submission_id, s.file_path, s.upload_date, s.grade
             FROM enrollments e
             JOIN trainees tr ON tr.trainees_id = e.trainees_id
             LEFT JOIN assignments a ON a.offering_id = e.offering_id
             LEFT JOIN submissions s ON s.assignment_id = a.assignment_id
                                    AND s.trainees_id = e.trainees_id
             WHERE e.offering_id = ?
               AND e.enrollments_status IN " . self::ACTIVE . "
             ORDER BY tr.trainees_name"
        );
        $stmt->execute([$offeringId]);

        return $stmt->fetchAll();
    }

    public function updateGrade(int $submissionId, int $grade): void
    {
        $this->pdo->prepare("UPDATE submissions SET grade = ? WHERE submission_id = ?")
            ->execute([$grade, $submissionId]);
    }

    // The stored file name, only if the submission belongs to this instructor's course
    public function getSubmissionFile(int $instructorId, int $submissionId): string|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT s.file_path
             FROM submissions s
             JOIN assignments a ON a.assignment_id = s.assignment_id
             JOIN course_offering co ON co.offering_id = a.offering_id
             WHERE s.submission_id = ? AND co.instructor_id = ?
             LIMIT 1"
        );
        $stmt->execute([$submissionId, $instructorId]);

        return $stmt->fetchColumn();
    }
}