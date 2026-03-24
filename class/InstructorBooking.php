<?php
require_once __DIR__ . "/../config.php";

class InstructorBooking
{
  private mysqli $conn;

  public function __construct()
  {
    $db = new Database();
    $this->conn = $db->connect();
  }

  public function counts(int $instructorId): array
  {
    $out = ["pending"=>0,"approved"=>0,"rejected"=>0,"cancelled"=>0];

    $stmt = $this->conn->prepare("
      SELECT status, COUNT(*) AS c
      FROM bookings
      WHERE instructor_id = ?
      GROUP BY status
    ");
    $stmt->bind_param("i", $instructorId);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($r = $res->fetch_assoc()) {
      $st = $r["status"];
      if (isset($out[$st])) $out[$st] = (int)$r["c"];
    }
    $stmt->close();

    return $out;
  }

  public function listByStatus(int $instructorId, string $status): array
  {
    $stmt = $this->conn->prepare("
      SELECT b.id, b.booking_date, b.start_time, b.end_time, b.status, b.note,
             st.student_id_no,
             CONCAT_WS(' ', st.first_name, NULLIF(st.middle_name,''), st.last_name) AS student_name,
             sub.name AS subject_name,
             COALESCE(sec.section_name, '-') AS section_name,
             CASE
               WHEN ss.id IS NULL THEN 0
               ELSE 1
             END AS is_enrolled
      FROM bookings b
      JOIN students st ON st.id = b.student_id
      JOIN subjects sub ON sub.id = b.subject_id
      LEFT JOIN sections sec ON sec.id = b.section_id
      LEFT JOIN student_subjects ss
        ON ss.student_id = b.student_id
       AND ss.subject_id  = b.subject_id
       AND ((b.section_id IS NULL AND ss.section_id IS NULL) OR ss.section_id = b.section_id)
      WHERE b.instructor_id = ? AND b.status = ?
      ORDER BY b.booking_date DESC, b.start_time DESC
    ");
    $stmt->bind_param("is", $instructorId, $status);
    $stmt->execute();
    $res = $stmt->get_result();

    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;

    $stmt->close();
    return $rows;
  }

  public function updateStatus(int $bookingId, int $instructorId, string $newStatus): bool
  {
    if ($bookingId <= 0) return false;

    // Only allow these statuses
    $allowed = ["approved","rejected","cancelled"];
    if (!in_array($newStatus, $allowed, true)) return false;

    $stmt = $this->conn->prepare("
      UPDATE bookings
      SET status = ?, updated_at = NOW()
      WHERE id = ? AND instructor_id = ?
        AND (
          (status = 'pending' AND ? IN ('approved','rejected','cancelled'))
          OR (status = 'approved' AND ? = 'cancelled')
        )
      LIMIT 1
    ");
    $stmt->bind_param("siiss", $newStatus, $bookingId, $instructorId, $newStatus, $newStatus);
    $ok = $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();

    return $ok && $affected > 0;
  }
}
