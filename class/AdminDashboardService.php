<?php
require_once __DIR__ . "/../config.php";

class AdminDashboardService
{
    private mysqli $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getStats(): array
    {
        return [
            "totalStudents"     => $this->count("SELECT COUNT(*) AS c FROM students"),
            "pendingStudents"   => $this->count("SELECT COUNT(*) AS c FROM students WHERE is_verified = 0"),
            "verifiedStudents"  => $this->count("SELECT COUNT(*) AS c FROM students WHERE is_verified = 1"),
            "totalInstructors"  => $this->count("SELECT COUNT(*) AS c FROM instructors"),
            "totalDepartments"  => $this->count("SELECT COUNT(*) AS c FROM departments"),
            "totalPrograms"     => $this->count("SELECT COUNT(*) AS c FROM programs"),
            "totalSubjects"     => $this->count("SELECT COUNT(*) AS c FROM subjects"),
        ];
    }

    public function approveStudent(int $studentId): bool
    {
        if ($studentId <= 0) return false;

        $stmt = $this->conn->prepare("UPDATE students SET is_verified = 1 WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $studentId);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    private function count(string $sql): int
    {
        $res = $this->conn->query($sql);
        if (!$res) return 0;
        $row = $res->fetch_assoc();
        return (int)($row["c"] ?? 0);
    }

    public function getDepartments(): array
    {
        $res = $this->conn->query("SELECT id, name FROM departments ORDER BY name ASC");
        $rows = [];
        while ($res && ($r = $res->fetch_assoc())) $rows[] = $r;
        return $rows;
    }

    public function getSubjects(): array
    {
        $res = $this->conn->query("SELECT id, subject_code, name FROM subjects ORDER BY subject_code ASC");
        $rows = [];
        while ($res && ($r = $res->fetch_assoc())) $rows[] = $r;
        return $rows;
    }

    public function listAll(): array
    {
        $sql = "
          SELECT i.id, i.first_name, i.middle_name, i.last_name, i.position, i.employee_id_no, i.email, i.is_active,
                 d.name AS department_name,
                 p.name AS program_name
          FROM instructors i
          LEFT JOIN departments d ON d.id = i.department_id
          LEFT JOIN programs p ON p.id = i.program_id
        ";

        $res = $this->conn->query($sql);
        if (!$res) return [];

        $rows = [];
        while ($r = $res->fetch_assoc()) {
            $r["subjects"] = $this->getInstructorSubjects((int)$r["id"]);
            $r["staff_role"] = 'instructor';
            $rows[] = $r;
        }

        usort($rows, function ($a, $b) {
            $an = strtolower(trim(($a['last_name'] ?? '') . ' ' . ($a['first_name'] ?? '')));
            $bn = strtolower(trim(($b['last_name'] ?? '') . ' ' . ($b['first_name'] ?? '')));
            return $an <=> $bn;
        });

        return $rows;
    }
    public function getInstructorSubjects(int $instructorId): array
    {
        $stmt = $this->conn->prepare("
          SELECT s.id, s.subject_code, s.name
          FROM instructor_subjects isub
          JOIN subjects s ON s.id = isub.subject_id
          WHERE isub.instructor_id = ?
          ORDER BY s.subject_code ASC
        ");
        $stmt->bind_param("i", $instructorId);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $stmt->close();
        return $rows;
    }

    public function getInstructorSemesterReportSY(int $syStart, int $sem): array
{
    [$start, $end] = $this->getSyRange($syStart, $sem);

    $sql = "
      SELECT
        b.instructor_id,
        CONCAT(i.first_name,' ', i.last_name) AS instructor_name,
        COUNT(*) AS total_bookings,
        COUNT(DISTINCT b.student_id) AS unique_students,
        COALESCE(SUM(TIMESTAMPDIFF(MINUTE,
          CONCAT(b.booking_date,' ', b.start_time),
          CONCAT(b.booking_date,' ', b.end_time)
        )) / 60, 0) AS total_hours
      FROM bookings b
      JOIN instructors i ON i.id = b.instructor_id
      WHERE b.booking_date BETWEEN ? AND ?
      GROUP BY b.instructor_id, instructor_name
      ORDER BY total_bookings DESC
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ss", $start, $end);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $rows ?: [];
}

private function getSyRange(int $syStart, int $sem): array
{
    if ($sem === 1) {
        // 1st Sem: Aug 18 – Dec 20 (SY start year)
        return ["$syStart-08-18", "$syStart-12-20"];
    }
    // 2nd Sem: Jan 26 – May 23 (SY end year)
    $syEnd = $syStart + 1;
    return ["$syEnd-01-26", "$syEnd-05-23"];
}

public function getInstructorBookingsForSemesterSY(int $instructorId, int $syStart, int $sem): array
{
    [$start, $end] = $this->getSyRange($syStart, $sem);

    $sql = "
      SELECT
        b.booking_date,
        b.start_time,
        b.end_time,
        b.status,
        s.first_name,
        s.middle_name,
        s.last_name,
        s.student_id_no,
        s.email,
        d.name AS department_name,
        p.name AS program_name,
        subj.subject_code
      FROM bookings b
      JOIN students s ON s.id = b.student_id
      LEFT JOIN departments d ON d.id = s.department_id
      LEFT JOIN programs p ON p.id = s.program_id
      LEFT JOIN subjects subj ON subj.id = b.subject_id
      WHERE b.instructor_id = ?
        AND b.booking_date BETWEEN ? AND ?
      ORDER BY b.booking_date DESC, b.start_time DESC
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("iss", $instructorId, $start, $end);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    foreach ($rows as &$r) {
        $r["student_name"] = trim(implode(" ", array_filter([
            $r["first_name"] ?? "",
            $r["middle_name"] ?? "",
            $r["last_name"] ?? ""
        ])));
    }
    unset($r);

    return $rows ?: [];
}

public function getSubjectsByTerm(int $syStart, int $sem): array
{
    $stmt = $this->conn->prepare("
      SELECT id, subject_code, name
      FROM subjects
      WHERE school_year_start = ? AND semester = ?
      ORDER BY subject_code ASC
    ");
    $stmt->bind_param("ii", $syStart, $sem);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows ?: [];
}

public function getInstructorSubjectsByTerm(int $instructorId, int $syStart, int $sem): array
{
    $stmt = $this->conn->prepare("
      SELECT s.id, s.subject_code, s.name,
             COALESCE(sec.section_name, '-') AS section_name,
             isub.section_id
      FROM instructor_subjects isub
      JOIN subjects s ON s.id = isub.subject_id
      LEFT JOIN sections sec ON sec.id = isub.section_id
      WHERE isub.instructor_id = ?
        AND isub.school_year_start = ?
        AND isub.semester = ?
      ORDER BY s.subject_code ASC, sec.section_name ASC
    ");
    $stmt->bind_param("iii", $instructorId, $syStart, $sem);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows ?: [];
}

public function assignInstructorSubjectTerm(int $instructorId, int $subjectId, int $syStart, int $sem, ?int $sectionId = null): array
{
    if ($instructorId <= 0 || $subjectId <= 0) {
        return ["success" => false, "error" => "Invalid instructor/subject."];
    }
    if ($sem !== 1 && $sem !== 2) {
        return ["success" => false, "error" => "Invalid semester."];
    }

    if ($sectionId !== null && $sectionId > 0) {
        $stmt = $this->conn->prepare("
          SELECT 1
          FROM sections
          WHERE id = ? AND subject_id = ? AND school_year_start = ? AND semester = ?
          LIMIT 1
        ");
        $stmt->bind_param("iiii", $sectionId, $subjectId, $syStart, $sem);
        $stmt->execute();
        $validSection = (bool)$stmt->get_result()->fetch_row();
        $stmt->close();

        if (!$validSection) {
            return ["success" => false, "error" => "Invalid section selected."];
        }

        $stmt = $this->conn->prepare("
          INSERT INTO instructor_subjects (instructor_id, subject_id, school_year_start, semester, section_id)
          VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("iiiii", $instructorId, $subjectId, $syStart, $sem, $sectionId);
    } else {
        $stmt = $this->conn->prepare("
          INSERT INTO instructor_subjects (instructor_id, subject_id, school_year_start, semester, section_id)
          VALUES (?, ?, ?, ?, NULL)
        ");
        $stmt->bind_param("iiii", $instructorId, $subjectId, $syStart, $sem);
    }

    $ok = $stmt->execute();
    $err = $stmt->error;
    $stmt->close();

    if (!$ok) {
        return ["success" => false, "error" => str_contains(strtolower($err), "duplicate") ? "Already assigned." : "Failed to assign."];
    }
    return ["success" => true, "message" => "Subject assigned."];
}

public function removeInstructorSubjectTerm(int $instructorId, int $subjectId, int $syStart, int $sem): bool
{
    $stmt = $this->conn->prepare("
      DELETE FROM instructor_subjects
      WHERE instructor_id = ? AND subject_id = ?
        AND school_year_start = ? AND semester = ?
      LIMIT 1
    ");
    $stmt->bind_param("iiii", $instructorId, $subjectId, $syStart, $sem);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
}

public function getInstructorDeptProg(int $instructorId): ?array
{
  $stmt = $this->conn->prepare("SELECT department_id, program_id FROM instructors WHERE id = ? LIMIT 1");
  $stmt->bind_param("i", $instructorId);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  $stmt->close();
  return $row ?: null;
}

public function getSubjectsByTermForDeptProg(int $syStart, int $sem, int $deptId, int $progId): array
{
  // subjects table: department_id, program_id, school_year_start, semester
  // if program_id is 0/null for the instructor, still allow dept-only subjects
  $sql = "
    SELECT id, subject_code, name
    FROM subjects
    WHERE school_year_start = ?
      AND semester = ?
      AND department_id = ?
      AND (program_id = ? OR program_id IS NULL OR ? = 0)
    ORDER BY subject_code ASC
  ";

  $stmt = $this->conn->prepare($sql);
  $stmt->bind_param("iiiii", $syStart, $sem, $deptId, $progId, $progId);
  $stmt->execute();
  $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $stmt->close();

  return $rows ?: [];
}

public function getStudents(): array
{
  $sql = "
    SELECT s.id, s.first_name, s.middle_name, s.last_name, s.student_id_no, s.email,
           d.name AS department_name,
           p.name AS program_name,
           s.department_id, s.program_id
    FROM students s
    LEFT JOIN departments d ON d.id = s.department_id
    LEFT JOIN programs p ON p.id = s.program_id
    ORDER BY s.last_name ASC, s.first_name ASC
  ";
  $res = $this->conn->query($sql);
  $rows = [];
  while ($res && ($r = $res->fetch_assoc())) $rows[] = $r;
  return $rows;
}

public function getStudentDeptProg(int $studentId): ?array
{
  $stmt = $this->conn->prepare("SELECT department_id, program_id FROM students WHERE id = ? LIMIT 1");
  $stmt->bind_param("i", $studentId);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  $stmt->close();
  return $row ?: null;
}

public function getStudentEnrollmentsByTerm(int $studentId, int $syStart, int $sem): array
{
  $stmt = $this->conn->prepare("
    SELECT s.id, s.subject_code, s.name
    FROM student_subjects ss
    JOIN subjects s ON s.id = ss.subject_id
    WHERE ss.student_id = ?
      AND ss.school_year_start = ?
      AND ss.semester = ?
    ORDER BY s.subject_code ASC
  ");
  $stmt->bind_param("iii", $studentId, $syStart, $sem);
  $stmt->execute();
  $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $stmt->close();
  return $rows ?: [];
}

public function enrollStudentToSubject(int $studentId, int $subjectId, int $syStart, int $sem): array
{
  if ($studentId <= 0 || $subjectId <= 0) return ["success"=>false, "error"=>"Invalid student/subject."];
  if ($sem !== 1 && $sem !== 2) return ["success"=>false, "error"=>"Invalid semester."];

  $stmt = $this->conn->prepare("
    INSERT INTO student_subjects (student_id, subject_id, school_year_start, semester)
    VALUES (?, ?, ?, ?)
  ");
  $stmt->bind_param("iiii", $studentId, $subjectId, $syStart, $sem);
  $ok = $stmt->execute();
  $err = $stmt->error;
  $stmt->close();

  if (!$ok) {
    $dup = stripos($err, "duplicate") !== false;
    return ["success"=>false, "error"=>$dup ? "Student already enrolled." : "Enroll failed."];
  }
  return ["success"=>true, "message"=>"Student enrolled."];
}

public function unenrollStudentFromSubject(int $studentId, int $subjectId, int $syStart, int $sem): bool
{
  $stmt = $this->conn->prepare("
    DELETE FROM student_subjects
    WHERE student_id = ? AND subject_id = ? AND school_year_start = ? AND semester = ?
    LIMIT 1
  ");
  $stmt->bind_param("iiii", $studentId, $subjectId, $syStart, $sem);
  $ok = $stmt->execute();
  $stmt->close();
  return $ok;
}

// List students with dept/program (and optional filters + search by student_id_no)
public function listStudents(?int $deptId = null, ?int $progId = null, string $q = ""): array
{
  $q = trim($q);

  $sql = "
    SELECT
      s.id,
      s.first_name, s.middle_name, s.last_name,
      s.student_id_no, s.email,
      s.department_id, s.program_id,
      d.name AS department_name,
      p.name AS program_name,
      s.is_verified
    FROM students s
    LEFT JOIN departments d ON d.id = s.department_id
    LEFT JOIN programs p ON p.id = s.program_id
    WHERE 1=1
  ";

  $types = "";
  $params = [];

  if (!empty($deptId) && $deptId > 0) {
    $sql .= " AND s.department_id = ? ";
    $types .= "i";
    $params[] = $deptId;
  }

  if (!empty($progId) && $progId > 0) {
    $sql .= " AND s.program_id = ? ";
    $types .= "i";
    $params[] = $progId;
  }

  if ($q !== "") {
    // search by student id no (partial)
    $sql .= " AND s.student_id_no LIKE ? ";
    $types .= "s";
    $params[] = "%" . $q . "%";
  }

  $sql .= " ORDER BY d.name ASC, p.name ASC, s.last_name ASC, s.first_name ASC ";

  $stmt = $this->conn->prepare($sql);
  if ($types !== "") $stmt->bind_param($types, ...$params);

  $stmt->execute();
  $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $stmt->close();

  return $rows ?: [];
}

// For program dropdown dependent on department (optional helper)
public function getProgramsByDepartment(int $deptId): array
{
  $stmt = $this->conn->prepare("SELECT id, name FROM programs WHERE department_id = ? ORDER BY name ASC");
  $stmt->bind_param("i", $deptId);
  $stmt->execute();
  $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $stmt->close();
  return $rows ?: [];
}

public function getStudentEnrollments(int $studentId): array
{
  $stmt = $this->conn->prepare("
    SELECT
      s.subject_code,
      s.name,
      ss.section_id,
      sec.section_name,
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

public function getSectionsForSubjectTerm(int $subjectId, int $syStart, int $sem): array
{
  $stmt = $this->conn->prepare("
    SELECT id, section_name
    FROM sections
    WHERE subject_id = ? AND school_year_start = ? AND semester = ?
    ORDER BY section_name ASC
  ");
  $stmt->bind_param("iii", $subjectId, $syStart, $sem);
  $stmt->execute();
  $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
  $stmt->close();
  return $rows ?: [];
}

public function addSection(int $subjectId, int $syStart, int $sem, string $sectionName): array
{
  $sectionName = trim($sectionName);
  if ($subjectId <= 0 || $syStart <= 0 || ($sem !== 1 && $sem !== 2) || $sectionName === "") {
    return ["success" => false, "error" => "Invalid section data."];
  }

  $stmt = $this->conn->prepare("
    INSERT INTO sections (subject_id, school_year_start, semester, section_name)
    VALUES (?, ?, ?, ?)
  ");
  $stmt->bind_param("iiis", $subjectId, $syStart, $sem, $sectionName);
  $ok = $stmt->execute();
  $err = $stmt->error;
  $stmt->close();

  if (!$ok) {
    $dup = stripos($err, "duplicate") !== false;
    return ["success" => false, "error" => $dup ? "Section already exists." : "Failed to add section."];
  }
  return ["success" => true, "message" => "Section added."];
}

public function enrollStudentToSubjectWithSection(int $studentId, int $subjectId, int $syStart, int $sem, ?int $sectionId): array
{
  if ($studentId <= 0 || $subjectId <= 0 || $syStart <= 0 || ($sem !== 1 && $sem !== 2)) {
    return ["success" => false, "error" => "Invalid enrollment data."];
  }

  // Optional: verify section belongs to same subject+term
  if ($sectionId && $sectionId > 0) {
    $stmt = $this->conn->prepare("
      SELECT 1 FROM sections
      WHERE id = ? AND subject_id = ? AND school_year_start = ? AND semester = ?
      LIMIT 1
    ");
    $stmt->bind_param("iiii", $sectionId, $subjectId, $syStart, $sem);
    $stmt->execute();
    $ok = (bool)$stmt->get_result()->fetch_row();
    $stmt->close();
    if (!$ok) return ["success" => false, "error" => "Invalid section selected."];
  }

  $stmt = $this->conn->prepare("
    INSERT INTO student_subjects (student_id, subject_id, school_year_start, semester, section_id)
    VALUES (?, ?, ?, ?, ?)
  ");
  $sec = $sectionId && $sectionId > 0 ? $sectionId : null;
  $stmt->bind_param("iiiii", $studentId, $subjectId, $syStart, $sem, $sec);
  // ^ mysqli doesn’t like null int via bind_param sometimes; if this errors, tell me and I’ll switch to conditional SQL.

  $ok = $stmt->execute();
  $err = $stmt->error;
  $stmt->close();

  if (!$ok) {
    $dup = stripos($err, "duplicate") !== false;
    return ["success" => false, "error" => $dup ? "Student already enrolled." : "Enroll failed."];
  }

  return ["success" => true, "message" => "Student enrolled."];
}



public function getUnifiedBookingSummarySY(int $syStart, int $sem): array
{
    [$start, $end] = $this->getSyRange($syStart, $sem);
    $sql = "
      SELECT
        'instructor' AS staff_role,
        b.instructor_id AS staff_id,
        CONCAT(i.first_name,' ', i.last_name) AS staff_name,
        COUNT(*) AS total_bookings,
        COUNT(DISTINCT b.student_id) AS unique_students,
        COALESCE(SUM(TIMESTAMPDIFF(MINUTE,
          CONCAT(b.booking_date,' ', b.start_time),
          CONCAT(b.booking_date,' ', b.end_time)
        )) / 60, 0) AS total_hours
      FROM bookings b
      JOIN instructors i ON i.id = b.instructor_id
      WHERE b.booking_date BETWEEN ? AND ?
      GROUP BY b.instructor_id, staff_name
      ORDER BY staff_name ASC
    ";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param('ss', $start, $end);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows ?: [];
}

public function getUnifiedBookingsForStaffSY(string $staffRole, int $staffId, int $syStart, int $sem): array
{
    [$start, $end] = $this->getSyRange($syStart, $sem);
    if ($staffId <= 0) return [];

    $sql = "
      SELECT
        'academic' AS consultation_type,
        CONCAT(i.first_name,' ', i.last_name) AS staff_name,
        CONCAT(s.first_name, ' ', COALESCE(NULLIF(s.middle_name,''), ''), CASE WHEN COALESCE(NULLIF(s.middle_name,''), '') <> '' THEN ' ' ELSE '' END, s.last_name) AS student_name,
        s.student_id_no,
        s.email,
        d.name AS department_name,
        p.name AS program_name,
        COALESCE(subj.subject_code, '-') AS subject_code,
        '' AS concern_type,
        '' AS note,
        b.booking_date,
        b.start_time,
        b.end_time,
        b.status
      FROM bookings b
      JOIN students s ON s.id = b.student_id
      JOIN instructors i ON i.id = b.instructor_id
      LEFT JOIN departments d ON d.id = s.department_id
      LEFT JOIN programs p ON p.id = s.program_id
      LEFT JOIN subjects subj ON subj.id = b.subject_id
      WHERE b.instructor_id = ?
        AND b.booking_date BETWEEN ? AND ?
      ORDER BY b.booking_date DESC, b.start_time DESC
    ";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param('iss', $staffId, $start, $end);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $rows ?: [];
}


public function getAnalyticsOverviewSY(int $syStart, int $sem): array
{
    [$start, $end] = $this->getSyRange($syStart, $sem);

    $overviewSql = "
      SELECT
        COUNT(*) AS total_bookings,
        COUNT(DISTINCT student_id) AS unique_students,
        COUNT(DISTINCT instructor_id) AS active_instructors,
        COALESCE(SUM(TIMESTAMPDIFF(MINUTE,
          CONCAT(booking_date,' ', start_time),
          CONCAT(booking_date,' ', end_time)
        )) / 60, 0) AS total_hours,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending_count,
        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) AS approved_count,
        SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) AS rejected_count,
        SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled_count
      FROM bookings
      WHERE booking_date BETWEEN ? AND ?
    ";
    $stmt = $this->conn->prepare($overviewSql);
    $stmt->bind_param('ss', $start, $end);
    $stmt->execute();
    $overview = $stmt->get_result()->fetch_assoc() ?: [];
    $stmt->close();

    return [
      'total_bookings' => (int)($overview['total_bookings'] ?? 0),
      'unique_students' => (int)($overview['unique_students'] ?? 0),
      'active_instructors' => (int)($overview['active_instructors'] ?? 0),
      'total_hours' => (float)($overview['total_hours'] ?? 0),
      'pending_count' => (int)($overview['pending_count'] ?? 0),
      'approved_count' => (int)($overview['approved_count'] ?? 0),
      'rejected_count' => (int)($overview['rejected_count'] ?? 0),
      'cancelled_count' => (int)($overview['cancelled_count'] ?? 0),
    ];
}

public function getTopSubjectsSY(int $syStart, int $sem, int $limit = 5): array
{
    [$start, $end] = $this->getSyRange($syStart, $sem);
    $limit = max(1, min(20, $limit));
    $sql = "
      SELECT subj.subject_code, subj.name, COUNT(*) AS total_bookings
      FROM bookings b
      JOIN subjects subj ON subj.id = b.subject_id
      WHERE b.booking_date BETWEEN ? AND ?
      GROUP BY subj.id, subj.subject_code, subj.name
      ORDER BY total_bookings DESC, subj.subject_code ASC
      LIMIT {$limit}
    ";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param('ss', $start, $end);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC) ?: [];
    $stmt->close();
    return $rows;
}

public function getMonthlyBookingTrendSY(int $syStart, int $sem): array
{
    [$start, $end] = $this->getSyRange($syStart, $sem);
    $sql = "
      SELECT DATE_FORMAT(booking_date, '%Y-%m') AS ym, COUNT(*) AS total_bookings
      FROM bookings
      WHERE booking_date BETWEEN ? AND ?
      GROUP BY DATE_FORMAT(booking_date, '%Y-%m')
      ORDER BY ym ASC
    ";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param('ss', $start, $end);
    $stmt->execute();
    $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC) ?: [];
    $stmt->close();
    return $rows;
}

private function tableExists(string $table): bool
{
    $stmt = $this->conn->prepare("
      SELECT 1 FROM information_schema.tables
      WHERE table_schema = DATABASE() AND table_name = ?
      LIMIT 1
    ");
    $stmt->bind_param("s", $table);
    $stmt->execute();
    $res = $stmt->get_result();
    $ok = $res && $res->num_rows > 0;
    $stmt->close();
    return $ok;
}
}
