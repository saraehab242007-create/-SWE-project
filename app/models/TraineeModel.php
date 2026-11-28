<?php

require_once dirname(__DIR__, 2) . '/config/Database.php';

class TraineeModel
{
    private const ACTIVE    = "('Enrolled', 'Active')";
    private const DAY_ORDER = "FIELD(co.day_of_week, 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday')";

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->connect();
    }

    public function getTraineeByUserId(int $userId): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT t.*, tr.tier_name
             FROM trainees t
             JOIN tiers tr ON tr.tier_id = t.tier_id
             WHERE t.users_id = ?
             LIMIT 1"
        );
        $stmt->execute([$userId]);

        return $stmt->fetch();
    }

    // All scheduled courses, flagged with whether this trainee is enrolled
    public function getOfferings(int $traineeId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT co.offering_id, co.day_of_week, co.start_time, co.end_time,
                    m.module_name, m.module_code, m.term, m.tier_id, tr.tier_name,
                    i.title, i.first_name, i.last_name, r.room_name,
                    (SELECT COUNT(*) FROM enrollments e
                      WHERE e.offering_id = co.offering_id
                        AND e.trainees_id = ?
                        AND e.enrollments_status IN " . self::ACTIVE . ") AS is_enrolled
             FROM course_offering co
             JOIN modules m ON m.module_id = co.module_id
             JOIN tiers tr ON tr.tier_id = m.tier_id
             LEFT JOIN instructors i ON i.instructor_id = co.instructor_id
             LEFT JOIN room r ON r.room_id = co.room_id
             ORDER BY m.tier_id, " . self::DAY_ORDER . ", co.start_time"
        );
        $stmt->execute([$traineeId]);

        return $stmt->fetchAll();
    }

    public function getOfferingById(int $offeringId): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT co.*, m.tier_id, m.module_name
             FROM course_offering co
             JOIN modules m ON m.module_id = co.module_id
             WHERE co.offering_id = ?
             LIMIT 1"
        );
        $stmt->execute([$offeringId]);

        return $stmt->fetch();
    }

    public function isEnrolled(int $traineeId, int $offeringId): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM enrollments
             WHERE trainees_id = ? AND offering_id = ?
               AND enrollments_status IN " . self::ACTIVE
        );
        $stmt->execute([$traineeId, $offeringId]);

        return (int) $stmt->fetchColumn() > 0;
    }

    // True if an enrolled course overlaps a new 2-hour session on this day
    public function hasScheduleConflict(int $traineeId, string $day, string $start): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM enrollments e
             JOIN course_offering co ON co.offering_id = e.offering_id
             WHERE e.trainees_id = ?
               AND e.enrollments_status IN " . self::ACTIVE . "
               AND co.day_of_week = ?
               AND co.start_time < ADDTIME(?, '02:00:00')
               AND COALESCE(co.end_time, ADDTIME(co.start_time, '02:00:00')) > ?"
        );
        $stmt->execute([$traineeId, $day, $start, $start]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function enroll(int $traineeId, int $offeringId): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO enrollments (trainees_id, offering_id, enrollments_status)
             VALUES (?, ?, 'Enrolled')"
        );
        $stmt->execute([$traineeId, $offeringId]);
    }

    // Registered courses (timetable and dashboard)
    public function getEnrolled(int $traineeId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT e.enrollments_id, e.enrollments_status,
                    co.offering_id, co.day_of_week, co.start_time, co.end_time,
                    m.module_name, m.module_code, tr.tier_name, r.room_name
             FROM enrollments e
             JOIN course_offering co ON co.offering_id = e.offering_id
             JOIN modules m ON m.module_id = co.module_id
             JOIN tiers tr ON tr.tier_id = m.tier_id
             LEFT JOIN room r ON r.room_id = co.room_id
             WHERE e.trainees_id = ?
               AND e.enrollments_status IN " . self::ACTIVE . "
             ORDER BY " . self::DAY_ORDER . ", co.start_time"
        );
        $stmt->execute([$traineeId]);

        return $stmt->fetchAll();
    }

    // Registered courses + the instructor's question + this trainee's answer
    public function getAnswerRows(int $traineeId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT e.enrollments_id, co.offering_id,
                    m.module_code, m.module_name, tr.tier_name,
                    a.assignment_id, a.text_question AS question_text,
                    s.submission_id, s.file_path, s.upload_date, s.grade
             FROM enrollments e
             JOIN course_offering co ON co.offering_id = e.offering_id
             JOIN modules m ON m.module_id = co.module_id
             JOIN tiers tr ON tr.tier_id = m.tier_id
             LEFT JOIN assignments a ON a.offering_id = co.offering_id
             LEFT JOIN submissions s ON s.assignment_id = a.assignment_id
                                    AND s.trainees_id = e.trainees_id
             WHERE e.trainees_id = ?
               AND e.enrollments_status IN " . self::ACTIVE . "
             ORDER BY m.module_code"
        );
        $stmt->execute([$traineeId]);

        return $stmt->fetchAll();
    }

    // One enrollment, only if it belongs to this trainee
    public function getAnswerRow(int $traineeId, int $enrollmentId): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT e.enrollments_id,
                    a.assignment_id, a.text_question AS question_text,
                    s.submission_id, s.file_path, s.grade
             FROM enrollments e
             JOIN course_offering co ON co.offering_id = e.offering_id
             LEFT JOIN assignments a ON a.offering_id = co.offering_id
             LEFT JOIN submissions s ON s.assignment_id = a.assignment_id
                                    AND s.trainees_id = e.trainees_id
             WHERE e.enrollments_id = ?
               AND e.trainees_id = ?
               AND e.enrollments_status IN " . self::ACTIVE . "
             LIMIT 1"
        );
        $stmt->execute([$enrollmentId, $traineeId]);

        return $stmt->fetch();
    }

    // First upload inserts; a re-upload replaces the previous answer
    public function saveSubmission(int $assignmentId, int $traineeId, string $filePath): void
    {
        $stmt = $this->pdo->prepare(
            "SELECT submission_id FROM submissions
             WHERE assignment_id = ? AND trainees_id = ?
             LIMIT 1"
        );
        $stmt->execute([$assignmentId, $traineeId]);
        $existing = $stmt->fetchColumn();

        if ($existing !== false) {
            $this->pdo->prepare(
                "UPDATE submissions SET file_path = ?, upload_date = NOW()
                 WHERE submission_id = ?"
            )->execute([$filePath, $existing]);
            return;
        }

        $this->pdo->prepare(
            "INSERT INTO submissions (assignment_id, trainees_id, file_path, upload_date)
             VALUES (?, ?, ?, NOW())"
        )->execute([$assignmentId, $traineeId, $filePath]);
    }

    // Transcript: every registered course with its grade
    public function getTranscript(int $traineeId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT e.enrollments_status,
                    co.day_of_week, co.start_time, co.end_time,
                    m.module_code, m.module_name, m.term, tr.tier_name,
                    s.submission_id, s.grade
             FROM enrollments e
             JOIN course_offering co ON co.offering_id = e.offering_id
             JOIN modules m ON m.module_id = co.module_id
             JOIN tiers tr ON tr.tier_id = m.tier_id
             LEFT JOIN assignments a ON a.offering_id = co.offering_id
             LEFT JOIN submissions s ON s.assignment_id = a.assignment_id
                                    AND s.trainees_id = e.trainees_id
             WHERE e.trainees_id = ?
             ORDER BY tr.tier_id, m.module_code"
        );
        $stmt->execute([$traineeId]);

        return $stmt->fetchAll();
    }
}