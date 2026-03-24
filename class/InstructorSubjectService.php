<?php
declare(strict_types=1);

require_once __DIR__ . "/../config.php";

class InstructorSubjectService {
  private mysqli $conn;

  public function __construct(?mysqli $conn = null) {
    if ($conn) { $this->conn = $conn; return; }
    $db = new Database();
    $this->conn = $db->connect();
  }

  public function listAssigned(int $instructorId): array {
  $stmt = $this->conn->prepare("
    SELECT 
      s.id,
      s.subject_code,
      s.name,
      COALESCE(sec.section_name, '-') AS section_name
    FROM instructor_subjects isub
    JOIN subjects s ON s.id = isub.subject_id
    LEFT JOIN sections sec ON sec.id = isub.section_id
    WHERE isub.instructor_id = ?
    ORDER BY s.subject_code ASC, sec.section_name ASC
  ");
  $stmt->bind_param("i", $instructorId);
  $stmt->execute();
  $res = $stmt->get_result();

  $rows = [];
  while ($r = $res->fetch_assoc()) $rows[] = $r;
  $stmt->close();
  return $rows;
}

  public function listAvailableToAdd(int $instructorId): array {
    // optional: limit to instructor department
    $stmtDept = $this->conn->prepare("SELECT department_id FROM instructors WHERE id=? LIMIT 1");
    $stmtDept->bind_param("i", $instructorId);
    $stmtDept->execute();
    $ins = $stmtDept->get_result()->fetch_assoc();
    $stmtDept->close();

    $deptId = (int)($ins["department_id"] ?? 0);

    if ($deptId > 0) {
      $stmt = $this->conn->prepare("
        SELECT s.id, s.subject_code, s.name
        FROM subjects s
        WHERE s.department_id = ?
          AND NOT EXISTS (
            SELECT 1 FROM instructor_subjects isub
            WHERE isub.instructor_id = ? AND isub.subject_id = s.id
          )
        ORDER BY s.subject_code ASC, s.name ASC
      ");
      $stmt->bind_param("ii", $deptId, $instructorId);
    } else {
      // fallback: show all unassigned
      $stmt = $this->conn->prepare("
        SELECT s.id, s.subject_code, s.name
        FROM subjects s
        WHERE NOT EXISTS (
          SELECT 1 FROM instructor_subjects isub
          WHERE isub.instructor_id = ? AND isub.subject_id = s.id
        )
        ORDER BY s.subject_code ASC, s.name ASC
      ");
      $stmt->bind_param("i", $instructorId);
    }

    $stmt->execute();
    $res = $stmt->get_result();
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $stmt->close();
    return $rows;
  }

  public function assign(int $instructorId, int $subjectId): array {
    if ($instructorId <= 0 || $subjectId <= 0) return ["success"=>false,"error"=>"Invalid IDs"];

    $stmt = $this->conn->prepare("
      INSERT IGNORE INTO instructor_subjects (instructor_id, subject_id)
      VALUES (?, ?)
    ");
    $stmt->bind_param("ii", $instructorId, $subjectId);
    $ok = $stmt->execute();
    $err = $stmt->error;
    $stmt->close();

    if (!$ok) return ["success"=>false,"error"=>$err ?: "Assign failed"];
    return ["success"=>true,"message"=>"Subject added ✅"];
  }

  public function unassign(int $instructorId, int $subjectId): array {
    if ($instructorId <= 0 || $subjectId <= 0) return ["success"=>false,"error"=>"Invalid IDs"];

    $stmt = $this->conn->prepare("
      DELETE FROM instructor_subjects
      WHERE instructor_id = ? AND subject_id = ?
      LIMIT 1
    ");
    $stmt->bind_param("ii", $instructorId, $subjectId);
    $ok = $stmt->execute();
    $err = $stmt->error;
    $stmt->close();

    if (!$ok) return ["success"=>false,"error"=>$err ?: "Remove failed"];
    return ["success"=>true,"message"=>"Subject removed ✅"];
  }
}