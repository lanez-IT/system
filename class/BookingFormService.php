<?php
require_once __DIR__ . "/../config.php";

class BookingFormService
{
  private mysqli $conn;

  public function __construct()
  {
    $db = new Database();
    $this->conn = $db->connect();
  }

  public function getInstructors(): array
  {
    // Works whether you use full_name OR first/middle/last
    $res = $this->conn->query("
      SELECT id,
             COALESCE(CONCAT_WS(' ', first_name, middle_name, last_name)) AS full_name
      FROM instructors
      WHERE is_active = 1
    ");

    $rows = [];
    while ($res && ($r = $res->fetch_assoc())) $rows[] = $r;
    return $rows;
  }

  public function getSubjectsForStudent(int $studentId): array
  {
    if ($studentId <= 0) return [];

    $stmt = $this->conn->prepare("
      SELECT DISTINCT s.id, s.subject_code, s.name
      FROM student_subjects ss
      JOIN subjects s ON s.id = ss.subject_id
      WHERE ss.student_id = ?
      ORDER BY s.subject_code ASC
    ");
    $stmt->bind_param("i", $studentId);
    $stmt->execute();

    $rows = [];
    $res = $stmt->get_result();
    while ($res && ($r = $res->fetch_assoc())) $rows[] = $r;

    $stmt->close();
    return $rows;
  }

  private function getSySemFromDate(string $bookingDate): array
{
  $dt = DateTime::createFromFormat("Y-m-d", $bookingDate);
  if (!$dt || $dt->format("Y-m-d") !== $bookingDate) return [0, 0];

  $y = (int)$dt->format("Y");
  $md = $dt->format("m-d");

  if ($md >= "08-18" && $md <= "12-20") return [$y, 1];
  if ($md >= "01-26" && $md <= "05-23") return [$y - 1, 2];

  return [0, 0];
}

public function getSectionsForStudentSubjectOnDate(int $studentId, int $subjectId, string $bookingDate): array
{
  if ($studentId <= 0 || $subjectId <= 0) return [];

  [$syStart, $sem] = $this->getSySemFromDate($bookingDate);
  if ($syStart <= 0 || ($sem !== 1 && $sem !== 2)) return [];

  $stmt = $this->conn->prepare("
    SELECT sec.id, sec.section_name
    FROM student_subjects ss
    JOIN sections sec ON sec.id = ss.section_id
    WHERE ss.student_id = ?
      AND ss.subject_id = ?
      AND ss.school_year_start = ?
      AND ss.semester = ?
    ORDER BY sec.section_name ASC
  ");
  $stmt->bind_param("iiii", $studentId, $subjectId, $syStart, $sem);
  $stmt->execute();

  $rows = [];
  $res = $stmt->get_result();
  while ($res && ($r = $res->fetch_assoc())) {
    $rows[] = $r;
  }

  $stmt->close();
  return $rows;
}


public function getInstructorSubjects(int $instructorId): array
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

  $rows = [];
  $res = $stmt->get_result();
  while ($res && ($r = $res->fetch_assoc())) $rows[] = $r;

  $stmt->close();
  return $rows;
}
}
