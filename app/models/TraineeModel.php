<?php

require_once dirname(__DIR__, 2) . '/config/Database.php';

class TraineeModel
{
    private $pdo;

    public function __construct()
    {
        $database = new Database();
        $this->pdo = $database->connect();
    }

    public function getTraineeByUserId($userId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT t.*, tr.tier_name
             FROM trainees t
             JOIN tiers tr ON t.tier_id = tr.tier_id
             WHERE t.users_id = ?
             LIMIT 1"
        );

        $stmt->execute([$userId]);

        return $stmt->fetch();
    }

    public function getAllOfferings()
    {
        $stmt = $this->pdo->query(
            "SELECT 
                co.offering_id,
                co.day_of_week,
                co.start_time,
                co.end_time,
                m.module_name,
                m.module_code,
                m.tier_id,
                tr.tier_name
             FROM course_offering co
             JOIN modules m ON co.module_id = m.module_id
             JOIN tiers tr ON m.tier_id = tr.tier_id
             ORDER BY m.tier_id ASC, co.day_of_week ASC, co.start_time ASC"
        );

        return $stmt;
    }

    public function getAllOfferingsWithStatus($traineeId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT 
                co.offering_id,
                co.day_of_week,
                co.start_time,
                co.end_time,
                m.module_name,
                m.module_code,
                m.tier_id,
                tr.tier_name,
                (SELECT COUNT(*) FROM enrollments e 
                 WHERE e.offering_id = co.offering_id 
                   AND e.trainees_id = ? 
                   AND e.enrollments_status IN ('Enrolled', 'Active')) AS is_enrolled
             FROM course_offering co
             JOIN modules m ON co.module_id = m.module_id
             JOIN tiers tr ON m.tier_id = tr.tier_id
             ORDER BY m.tier_id ASC, co.day_of_week ASC, co.start_time ASC"
        );

        $stmt->execute([$traineeId]);

        return $stmt;
    }

    public function getEnrolledOfferings($traineeId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT 
                e.enrollments_id,
                e.enrollments_status,
                co.offering_id,
                co.day_of_week,
                co.start_time,
                co.end_time,
                m.module_name,
                m.module_code,
                tr.tier_name
             FROM enrollments e
             JOIN course_offering co ON e.offering_id = co.offering_id
             JOIN modules m ON co.module_id = m.module_id
             JOIN tiers tr ON m.tier_id = tr.tier_id
             WHERE e.trainees_id = ?
               AND e.enrollments_status IN ('Enrolled', 'Active')
             ORDER BY co.start_time ASC"
        );

        $stmt->execute([$traineeId]);

        return $stmt;
    }

    public function getOfferingById($offeringId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT co.*, m.tier_id, m.module_name
             FROM course_offering co
             JOIN modules m ON co.module_id = m.module_id
             WHERE co.offering_id = ?
             LIMIT 1"
        );

        $stmt->execute([$offeringId]);

        return $stmt->fetch();
    }

    public function isEnrolled($traineeId, $offeringId)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM enrollments
             WHERE trainees_id = ?
               AND offering_id = ?
               AND enrollments_status IN ('Enrolled', 'Active')"
        );

        $stmt->execute([$traineeId, $offeringId]);

        if ($stmt->fetchColumn() > 0) {
            return true;
        }
        return false;
    }

    public function hasScheduleConflict($traineeId, $dayOfWeek, $startTime)
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM enrollments e
             JOIN course_offering co ON e.offering_id = co.offering_id
             WHERE e.trainees_id = ?
               AND e.enrollments_status IN ('Enrolled', 'Active')
               AND co.day_of_week = ?
               AND co.start_time = ?"
        );

        $stmt->execute([$traineeId, $dayOfWeek, $startTime]);

        if ($stmt->fetchColumn() > 0) {
            return true;
        }
        return false;
    }

    public function enrollTrainee($traineeId, $offeringId)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO enrollments (trainees_id, offering_id, enrollments_status)
             VALUES (?, ?, 'Enrolled')"
        );

        return $stmt->execute([$traineeId, $offeringId]);
    }
}