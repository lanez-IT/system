<?php
require_once __DIR__ . "/../config.php";

class StudentBookingService
{
  private mysqli $conn;

  public function __construct()
  {
    $db = new Database();
    $this->conn = $db->connect();
  }

  public function listMyBookings(int $studentId): array
  {
    $stmt = $this->conn->prepare("
      SELECT
        b.id,
        'academic' AS consultation_type,
        b.booking_date,
        b.start_time,
        b.end_time,
        b.status,
        b.note,
        CONCAT_WS(' ', i.first_name, NULLIF(i.middle_name,''), i.last_name) AS counterpart_name,
        s.name AS topic_name
      FROM bookings b
      JOIN instructors i ON i.id = b.instructor_id
      JOIN subjects s ON s.id = b.subject_id
      WHERE b.student_id = ?
      ORDER BY b.booking_date DESC, b.start_time DESC
    ");
    $stmt->bind_param('i', $studentId);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows ?: [];
  }

  public function listMyHistory(int $studentId): array
  {
    $stmt = $this->conn->prepare("
      SELECT
        b.id,
        b.booking_date,
        b.start_time,
        b.end_time,
        b.status,
        b.note,
        CONCAT_WS(' ', i.first_name, NULLIF(i.middle_name,''), i.last_name) AS instructor_name,
        s.name AS subject_name,
        s.subject_code
      FROM bookings b
      JOIN instructors i ON i.id = b.instructor_id
      JOIN subjects s ON s.id = b.subject_id
      WHERE b.student_id = ?
        AND (b.status <> 'pending' OR b.booking_date < CURDATE())
      ORDER BY b.booking_date DESC, b.start_time DESC
    ");
    $stmt->bind_param('i', $studentId);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows ?: [];
  }

  public function getStudentHistorySummary(int $studentId): array
  {
    $sql = "
      SELECT
        COUNT(*) AS total_records,
        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved_count,
        SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected_count,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_count
      FROM bookings
      WHERE student_id = ?
        AND (status <> 'pending' OR booking_date < CURDATE())
    ";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param('i', $studentId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc() ?: [];
    $stmt->close();
    return [
      'total_records' => (int)($row['total_records'] ?? 0),
      'approved_count' => (int)($row['approved_count'] ?? 0),
      'rejected_count' => (int)($row['rejected_count'] ?? 0),
      'cancelled_count' => (int)($row['cancelled_count'] ?? 0),
    ];
  }
}