<?php

require_once dirname(__DIR__, 2) . '/config/Database.php';

class CourseOfferingModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->connect();
    }

    public function getModules(): array
    {
        $stmt = $this->pdo->query(
            "SELECT m.module_id, m.module_name, m.module_code, m.term, t.tier_name
             FROM Modules m
             JOIN Tiers t ON t.tier_id = m.tier_id
             ORDER BY t.tier_id, m.module_code"
        );
        return $stmt->fetchAll();
    }

    public function getInstructors(): array
    {
        $stmt = $this->pdo->query(
            "SELECT instructor_id, first_name, last_name, title, department
             FROM Instructors
             ORDER BY first_name, last_name"
        );
        return $stmt->fetchAll();
    }

    public function getRooms(): array
    {
        $stmt = $this->pdo->query(
            "SELECT room_id, room_name, capacity
             FROM Room
             ORDER BY room_name"
        );
        return $stmt->fetchAll();
    }
////////
    public function hasConflict(string $dayOfWeek, string $startTime, int $roomId, int $instructorId, int $ignoreId = 0): array
    {
        $conflicts = [];

        $sqlRoom = "SELECT COUNT(*)
                    FROM Course_offering
                    WHERE day_of_week = ?
                      AND room_id = ?
                      AND offering_id != ?
                      AND start_time < ADDTIME(?, '02:00:00')
                      AND end_time > ?";
        $stmtRoom = $this->pdo->prepare($sqlRoom);
        $stmtRoom->execute([$dayOfWeek, $roomId, $ignoreId, $startTime, $startTime]);
        if ((int) $stmtRoom->fetchColumn() > 0) {
            $conflicts['room_id'] = 'This room is already booked during an overlapping 2-hour time slot.';
        }

        $sqlInst = "SELECT COUNT(*)
                    FROM Course_offering
                    WHERE day_of_week = ?
                      AND instructor_id = ?
                      AND offering_id != ?
                      AND start_time < ADDTIME(?, '02:00:00')
                      AND end_time > ?";
        $stmtInst = $this->pdo->prepare($sqlInst);
        $stmtInst->execute([$dayOfWeek, $instructorId, $ignoreId, $startTime, $startTime]);
        if ((int) $stmtInst->fetchColumn() > 0) {
            $conflicts['instructor_id'] = 'This instructor is already assigned in this time';
        }

        return $conflicts;
    }
///////
    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO Course_offering (module_id, instructor_id, room_id, day_of_week, start_time)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['module_id'],
            $data['instructor_id'],
            $data['room_id'],
            $data['day_of_week'],
            $data['start_time'],
        ]);
    }

    public function getAllScheduled(): array
    {
        $sql = "SELECT co.offering_id,
                       co.day_of_week,
                       co.start_time,
                       co.end_time,
                       m.module_code,
                       m.module_name,
                       m.term,
                       t.tier_name,
                       i.title,
                       i.first_name,
                       i.last_name,
                       i.department,
                       r.room_name,
                       r.capacity
                FROM Course_offering co
                JOIN Modules m ON m.module_id = co.module_id
                JOIN Tiers t ON t.tier_id = m.tier_id
                JOIN Instructors i ON i.instructor_id = co.instructor_id
                JOIN Room r ON r.room_id = co.room_id
                ORDER BY FIELD(co.day_of_week, 'Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'),
                         co.start_time ASC";

        return $this->pdo->query($sql)->fetchAll();
    }
    //////
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM Course_offering WHERE offering_id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE Course_offering
             SET module_id = ?, instructor_id = ?, room_id = ?, day_of_week = ?, start_time = ?
             WHERE offering_id = ?"
        );
        $stmt->execute([
            $data['module_id'],
            $data['instructor_id'],
            $data['room_id'],
            $data['day_of_week'],
            $data['start_time'],
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM Course_offering WHERE offering_id = ?");
        $stmt->execute([$id]);
    }
    //////
}