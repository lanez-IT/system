<?php
require_once __DIR__ . "/../config.php";

class StudentSchedule {
  private mysqli $conn;

  public function __construct() {
    $db = new Database();
    $this->conn = $db->connect();
  }

  public function getInstructor(int $id): ?array {
    $stmt = $this->conn->prepare("
      SELECT id, full_name, department, expertise, email, avatar_url, bio, is_active
      FROM instructors
      WHERE id = ? AND is_active = 1
      LIMIT 1
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
  }

  public function getAvailableSchedules(int $instructorId): array {
    $stmt = $this->conn->prepare("
      SELECT id, instructor_id, day_of_week, start_time, end_time, location, notes, is_available
      FROM instructor_schedules
      WHERE instructor_id = ? AND is_available = 1
      ORDER BY day_of_week, start_time
    ");
    $stmt->bind_param("i", $instructorId);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows;
  }
}
