<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/NotificationService.php";

class StudentDashboardService
{
    private mysqli $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function hasNotifications(int $studentId): bool
    {
        $notif = new NotificationService($this->conn);
        return $notif->unreadCount('student', $studentId) > 0;
    }

    public function getInstructors(): array
    {
        $res = $this->conn->query("
            SELECT id, first_name, middle_name, last_name
            FROM instructors
            WHERE is_active = 1
        ");

        $rows = [];
        while ($res && ($r = $res->fetch_assoc())) {
            $rows[] = $r;
        }
        return $rows;
    }
    public function getInstructorSchedule(int $instructorId): array
    {
    $stmt = $this->conn->prepare("
        SELECT booking_date, start_time, end_time, slot_minutes
        FROM instructor_schedules
        WHERE instructor_id = ?
          AND is_available = 1
        ORDER BY booking_date ASC, start_time ASC
    ");
    $stmt->bind_param("i", $instructorId);
    $stmt->execute();
    $res = $stmt->get_result();

    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $stmt->close();

    return $rows;
    }

    public function getEnrolledSubjects(int $studentId): array
    {
        if ($studentId <= 0) return [];

        $stmt = $this->conn->prepare("
            SELECT
                s.subject_code,
                s.name,
                COALESCE(sec.section_name, '—') AS section_name,
                ss.school_year_start,
                ss.semester
            FROM student_subjects ss
            JOIN subjects s ON s.id = ss.subject_id
            LEFT JOIN sections sec ON sec.id = ss.section_id
            WHERE ss.student_id = ?
            ORDER BY ss.school_year_start DESC, ss.semester DESC, s.subject_code ASC
        ");
        $stmt->bind_param("i", $studentId);
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $rows ?: [];
    }

}
