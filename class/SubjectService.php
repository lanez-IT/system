<?php
class SubjectService {

  private mysqli $conn;

  public function __construct(?mysqli $conn = null) {
    if ($conn) { 
      $this->conn = $conn; 
      return; 
    }
    require_once __DIR__ . "/../config.php";
    $db = new Database();
    $this->conn = $db->connect();
  }

  public function all(): mysqli_result {
    return $this->conn->query("
      SELECT s.id, s.subject_code, s.name,
             s.school_year_start, s.semester,
             d.name AS department, p.name AS program, s.created_at
      FROM subjects s
      LEFT JOIN departments d ON d.id = s.department_id
      LEFT JOIN programs p ON p.id = s.program_id
      ORDER BY s.subject_code ASC
    ");
  }

  public function add(string $code, string $name, int $deptId = 0, int $progId = 0, ?int $schoolYearStart = null, ?int $semester = null): array
{
  $code = strtoupper(trim($code));
  $name = trim($name);

  // Term fields (School Year + Semester)
  if ($schoolYearStart === null || $schoolYearStart <= 0) {
    $schoolYearStart = (date("n") >= 8 ? (int)date("Y") : (int)date("Y") - 1);
  }
  if ($semester === null || ($semester !== 1 && $semester !== 2)) {
    $semester = 1;
  }

  if ($code === "" || $name === "") {
    return ["success" => false, "error" => "Subject code and name are required."];
  }

  // ✅ check duplicate subject_code first
  $chk = $this->conn->prepare("SELECT id FROM subjects WHERE subject_code = ? LIMIT 1");
  $chk->bind_param("s", $code);
  $chk->execute();
  $exists = $chk->get_result()->fetch_assoc();
  $chk->close();

  if ($exists) {
    return ["success" => false, "error" => "Subject code already exists: {$code}"];
  }

  $stmt = $this->conn->prepare("
    INSERT INTO subjects (subject_code, name, department_id, program_id, school_year_start, semester)
    VALUES (?, ?, NULLIF(?, 0), NULLIF(?, 0), ?, ?)
  ");
  $stmt->bind_param("ssiiii", $code, $name, $deptId, $progId, $schoolYearStart, $semester);

  $ok = $stmt->execute();
  $err = $stmt->error;
  $stmt->close();

  if (!$ok) return ["success" => false, "error" => $err ?: "Insert failed."];
  return ["success" => true, "message" => "Subject added ✅"];
}

  public function delete(int $id): bool {
    $stmt = $this->conn->prepare("DELETE FROM subjects WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
  }

  public function update(
    int $id,
    ?int $departmentId,
    ?int $programId,
    string $subjectCode,
    string $name,
    ?int $schoolYearStart = null,
    ?int $semester = null
): array
{
    $subjectCode = trim($subjectCode);
    $name = trim($name);

    // Term fields (optional)
    if ($schoolYearStart !== null && $schoolYearStart <= 0) $schoolYearStart = null;
    if ($semester !== null && ($semester !== 1 && $semester !== 2)) $semester = null;

    if ($id <= 0 || $subjectCode === "" || $name === "") {
        return ["success" => false, "error" => "Invalid subject data."];
    }

    $dep  = ($departmentId && $departmentId > 0) ? $departmentId : null;
    $prog = ($programId && $programId > 0) ? $programId : null;

    $stmt = $this->conn->prepare("
        UPDATE subjects
        SET department_id = ?, program_id = ?, subject_code = ?, name = ?,
            school_year_start = IFNULL(?, school_year_start),
            semester = IFNULL(?, semester)
        WHERE id = ?
        LIMIT 1
    ");

    $stmt->bind_param("iissiii", $dep, $prog, $subjectCode, $name, $schoolYearStart, $semester, $id);

    $ok = $stmt->execute();
    $stmt->close();

    return $ok
        ? ["success" => true, "message" => "Subject updated successfully."]
        : ["success" => false, "error" => "Failed to update subject."];
}
public function getSubject(int $id): ?array
{
  $stmt = $this->conn->prepare("
    SELECT id, department_id, program_id, subject_code, name, school_year_start, semester, created_at
    FROM subjects
    WHERE id=? LIMIT 1
  ");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  $stmt->close();
  return $row ?: null;
}

public function getDepartments(): array
{
  $res = $this->conn->query("SELECT id, name FROM departments ORDER BY name ASC");
  $rows = [];
  while ($res && ($r = $res->fetch_assoc())) $rows[] = $r;
  return $rows;
}


}
