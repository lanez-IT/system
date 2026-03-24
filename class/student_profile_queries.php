<?php

function cl_get_student_profile(mysqli $conn, int $studentId): ?array {
  $stmt = $conn->prepare("
    SELECT s.*,
           COALESCE(d.name,'') AS department_name,
           COALESCE(p.name,'') AS program_name
    FROM students s
    LEFT JOIN departments d ON d.id = s.department_id
    LEFT JOIN programs p ON p.id = s.program_id
    WHERE s.id = ?
    LIMIT 1
  ");
  $stmt->bind_param("i", $studentId);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  $stmt->close();
  return $row ?: null;
}

function cl_get_student_row(mysqli $conn, int $studentId): ?array {
  $stmt = $conn->prepare("SELECT * FROM students WHERE id=? LIMIT 1");
  $stmt->bind_param("i", $studentId);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  $stmt->close();
  return $row ?: null;
}

function cl_get_departments(mysqli $conn) {
  // Returns mysqli_result for streaming in templates
  return $conn->query("SELECT id, name FROM departments ORDER BY name ASC");
}
