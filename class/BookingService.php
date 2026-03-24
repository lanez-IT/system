<?php
// /ConsultLink/class/BookingService.php
declare(strict_types=1);

require_once __DIR__ . "/../config.php";

class BookingService {
  private mysqli $conn;

  public function __construct(?mysqli $conn = null) {
    if ($conn) { $this->conn = $conn; return; }
    $db = new Database();
    $this->conn = $db->connect();
  }

  public function listInstructors(string $q = ""): array {
    $q = trim($q);

    if ($q === "") {
      $sql = "
        SELECT id, first_name, middle_name, last_name, position, avatar_url
        FROM instructors
        WHERE is_active = 1
        ORDER BY last_name ASC, first_name ASC
      ";
      $res = $this->conn->query($sql);
      return $this->fetchAll($res);
    }

    $like = "%" . $q . "%";
    $stmt = $this->conn->prepare("
      SELECT id, first_name, middle_name, last_name, position, avatar_url
      FROM instructors
      WHERE is_active = 1
        AND (first_name LIKE ? OR middle_name LIKE ? OR last_name LIKE ?)
      ORDER BY last_name ASC, first_name ASC
    ");
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $this->fetchAll($res);
    $stmt->close();
    return $rows;
  }

  public function listSubjects(): array {
    $res = $this->conn->query("
      SELECT id, department_id, subject_code, name
      FROM subjects
      ORDER BY subject_code ASC
    ");
    return $this->fetchAll($res);
  }

  public function getAvailableSlots(int $instructorId, string $bookingDate): array {
    // Validate date
    $dt = DateTime::createFromFormat("Y-m-d", $bookingDate);
    if (!$dt || $dt->format("Y-m-d") !== $bookingDate) return [];

    // Schedules for that day
      $stmt = $this->conn->prepare("
        SELECT start_time, end_time, slot_minutes
        FROM instructor_schedules
        WHERE instructor_id = ?
          AND booking_date = ?
          AND is_available = 1
        ORDER BY start_time ASC
");

    $stmt->bind_param("is", $instructorId, $bookingDate);
    $stmt->execute();
    $schedRes = $stmt->get_result();
    $schedules = $this->fetchAll($schedRes);
    $stmt->close();

    if (!$schedules) return [];

    // Existing bookings that block time (pending/approved)
    $stmt2 = $this->conn->prepare("
      SELECT start_time, end_time
      FROM bookings
      WHERE instructor_id = ?
        AND booking_date = ?
        AND status IN ('pending','approved')
    ");
    $stmt2->bind_param("is", $instructorId, $bookingDate);
    $stmt2->execute();
    $bookRes = $stmt2->get_result();
    $booked = $this->fetchAll($bookRes);
    $stmt2->close();

    // Build slots
    $slots = [];
    foreach ($schedules as $sc) {
      $slotMinutes = max(5, (int)$sc["slot_minutes"]);
      $start = DateTime::createFromFormat("Y-m-d H:i:s", $bookingDate . " " . $sc["start_time"]);
      $end   = DateTime::createFromFormat("Y-m-d H:i:s", $bookingDate . " " . $sc["end_time"]);
      if (!$start || !$end || $start >= $end) continue;

      $cursor = clone $start;
      while (true) {
        $slotStart = clone $cursor;
        $slotEnd = (clone $cursor)->modify("+{$slotMinutes} minutes");

        if ($slotEnd > $end) break;

        if (!$this->overlapsAny($slotStart, $slotEnd, $bookingDate, $booked)) {
          $slots[] = [
            "booking_date" => $bookingDate,
            "start_time" => $slotStart->format("H:i:s"),
            "end_time" => $slotEnd->format("H:i:s"),
            "label" => $slotStart->format("h:i A") . " - " . $slotEnd->format("h:i A"),
          ];
        }

        $cursor->modify("+{$slotMinutes} minutes");
      }
    }

    return $slots;
  }

  public function createBooking(
    int $studentId,
    int $instructorId,
    int $subjectId,
    string $bookingDate,
    string $startTime,
    string $endTime,
    string $note = "",
    ?int $sectionId = null
  ): array {
    if ($studentId <= 0 || $instructorId <= 0 || $subjectId <= 0) {
      return ["success" => false, "error" => "Invalid IDs."];
    }

    [$syStart, $sem] = $this->getSySemFromDate($bookingDate);
    if ($syStart <= 0 || ($sem !== 1 && $sem !== 2)) {
      return ["success" => false, "error" => "Booking date is outside the semester schedule."];
    }

    if ($this->subjectHasSectionsForTerm($subjectId, $syStart, $sem) && (!$sectionId || $sectionId <= 0)) {
      return ["success" => false, "error" => "Please select your section."];
    }

    if (!$this->isStudentEnrolledForTerm($studentId, $subjectId, $syStart, $sem, $sectionId)) {
      return ["success" => false, "error" => "You are not enrolled in this subject/section for the selected term."];
    }

    if (!$this->isInstructorAssignedToStudentSubjectForTerm($instructorId, $subjectId, $syStart, $sem, $sectionId)) {
      return ["success" => false, "error" => "This instructor is not assigned to the selected subject/section for the selected term."];
    }

    $available = $this->getAvailableSlots($instructorId, $bookingDate);
    $found = false;
    foreach ($available as $s) {
      if ($s["start_time"] === $startTime && $s["end_time"] === $endTime) {
        $found = true; break;
      }
    }
    if (!$found) {
      return ["success" => false, "error" => "That slot is no longer available. Please reload slots."];
    }

    $note = trim($note);
    if (mb_strlen($note) > 255) $note = mb_substr($note, 0, 255);

    if ($sectionId && $sectionId > 0) {
      $stmt = $this->conn->prepare("
        INSERT INTO bookings (student_id, instructor_id, subject_id, section_id, booking_date, start_time, end_time, note, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
      ");
      $stmt->bind_param("iiiissss", $studentId, $instructorId, $subjectId, $sectionId, $bookingDate, $startTime, $endTime, $note);
    } else {
      $stmt = $this->conn->prepare("
        INSERT INTO bookings (student_id, instructor_id, subject_id, section_id, booking_date, start_time, end_time, note, status)
        VALUES (?, ?, ?, NULL, ?, ?, ?, ?, 'pending')
      ");
      $stmt->bind_param("iiissss", $studentId, $instructorId, $subjectId, $bookingDate, $startTime, $endTime, $note);
    }

    $ok = $stmt->execute();
    $err = $stmt->error;
    $stmt->close();

    if (!$ok) return ["success" => false, "error" => $err ?: "Booking insert failed."];

    return ["success" => true, "message" => "Booking request sent ✅ (pending approval)"];
  }

  private function getSySemFromDate(string $bookingDate): array {
    $dt = DateTime::createFromFormat("Y-m-d", $bookingDate);
    if (!$dt || $dt->format("Y-m-d") !== $bookingDate) return [0, 0];

    $y = (int)$dt->format("Y");
    $md = $dt->format("m-d");

    if ($md >= "08-18" && $md <= "12-20") return [$y, 1];
    if ($md >= "01-26" && $md <= "05-23") return [$y - 1, 2];

    return [0, 0];
  }

  private function subjectHasSectionsForTerm(int $subjectId, int $syStart, int $sem): bool {
    $stmt = $this->conn->prepare("
      SELECT 1 FROM sections
      WHERE subject_id = ? AND school_year_start = ? AND semester = ?
      LIMIT 1
    ");
    $stmt->bind_param("iii", $subjectId, $syStart, $sem);
    $stmt->execute();
    $ok = (bool)$stmt->get_result()->fetch_row();
    $stmt->close();
    return $ok;
  }

  private function isStudentEnrolledForTerm(int $studentId, int $subjectId, int $syStart, int $sem, ?int $sectionId): bool {
    if ($sectionId && $sectionId > 0) {
      $stmt = $this->conn->prepare("
        SELECT 1
        FROM student_subjects
        WHERE student_id = ?
          AND subject_id = ?
          AND school_year_start = ?
          AND semester = ?
          AND section_id = ?
        LIMIT 1
      ");
      $stmt->bind_param("iiiii", $studentId, $subjectId, $syStart, $sem, $sectionId);
    } else {
      $stmt = $this->conn->prepare("
        SELECT 1
        FROM student_subjects
        WHERE student_id = ?
          AND subject_id = ?
          AND school_year_start = ?
          AND semester = ?
        LIMIT 1
      ");
      $stmt->bind_param("iiii", $studentId, $subjectId, $syStart, $sem);
    }

    $stmt->execute();
    $ok = (bool)$stmt->get_result()->fetch_row();
    $stmt->close();
    return $ok;
  }

  private function overlapsAny(DateTime $slotStart, DateTime $slotEnd, string $bookingDate, array $booked): bool {
    foreach ($booked as $b) {
      $bStart = DateTime::createFromFormat("Y-m-d H:i:s", $bookingDate . " " . $b["start_time"]);
      $bEnd   = DateTime::createFromFormat("Y-m-d H:i:s", $bookingDate . " " . $b["end_time"]);
      if (!$bStart || !$bEnd) continue;

      // overlap if start < otherEnd AND end > otherStart
      if ($slotStart < $bEnd && $slotEnd > $bStart) return true;
    }
    return false;
  }

  private function fetchAll($mysqliResult): array {
    $rows = [];
    if (!$mysqliResult) return $rows;
    while ($r = $mysqliResult->fetch_assoc()) $rows[] = $r;
    return $rows;
  }

  public function getSubjectsForInstructor(int $instructorId): array
  {
    if ($instructorId <= 0) return [];

    $stmt = $this->conn->prepare("
      SELECT DISTINCT s.id, s.subject_code, s.name
      FROM instructor_subjects isub
      JOIN subjects s ON s.id = isub.subject_id
      WHERE isub.instructor_id = ?
      ORDER BY s.subject_code ASC, s.name ASC
    ");
    $stmt->bind_param("i", $instructorId);
    $stmt->execute();
    $res = $stmt->get_result();

    $rows = [];
    while ($r = $res->fetch_assoc()) {
      $rows[] = $r;
    }

    $stmt->close();
    return $rows;
  }

  public function getSubjectsForStudentByInstructor(int $studentId, int $instructorId): array
  {
    if ($studentId <= 0 || $instructorId <= 0) return [];

    $stmt = $this->conn->prepare("
      SELECT DISTINCT s.id, s.subject_code, s.name
      FROM student_subjects ss
      JOIN subjects s ON s.id = ss.subject_id
      JOIN instructor_subjects isub
        ON isub.subject_id = ss.subject_id
       AND isub.instructor_id = ?
       AND (isub.school_year_start IS NULL OR isub.school_year_start = ss.school_year_start)
       AND (isub.semester IS NULL OR isub.semester = ss.semester)
       AND (isub.section_id IS NULL OR isub.section_id = ss.section_id)
      WHERE ss.student_id = ?
      ORDER BY s.subject_code ASC, s.name ASC
    ");
    $stmt->bind_param("ii", $instructorId, $studentId);
    $stmt->execute();
    $res = $stmt->get_result();

    $rows = [];
    while ($r = $res->fetch_assoc()) {
      $rows[] = $r;
    }

    $stmt->close();
    return $rows;
  }

  public function getInstructorSubjects(int $instructorId): array
  {
    return $this->getSubjectsForInstructor($instructorId);
  }

  private function isInstructorAssignedToStudentSubjectForTerm(
    int $instructorId,
    int $subjectId,
    int $syStart,
    int $sem,
    ?int $sectionId
  ): bool {
    if ($sectionId && $sectionId > 0) {
      $stmt = $this->conn->prepare("
        SELECT 1
        FROM instructor_subjects
        WHERE instructor_id = ?
          AND subject_id = ?
          AND (school_year_start IS NULL OR school_year_start = ?)
          AND (semester IS NULL OR semester = ?)
          AND (section_id IS NULL OR section_id = ?)
        LIMIT 1
      ");
      $stmt->bind_param("iiiii", $instructorId, $subjectId, $syStart, $sem, $sectionId);
    } else {
      $stmt = $this->conn->prepare("
        SELECT 1
        FROM instructor_subjects
        WHERE instructor_id = ?
          AND subject_id = ?
          AND (school_year_start IS NULL OR school_year_start = ?)
          AND (semester IS NULL OR semester = ?)
        LIMIT 1
      ");
      $stmt->bind_param("iiii", $instructorId, $subjectId, $syStart, $sem);
    }

    $stmt->execute();
    $ok = (bool)$stmt->get_result()->fetch_row();
    $stmt->close();
    return $ok;
  }
}
