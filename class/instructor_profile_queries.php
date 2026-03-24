<?php

function cl_get_instructor_profile(mysqli $conn, int $instructorId): ?array {
  $stmt = $conn->prepare("
    SELECT i.*,
           COALESCE(d.name,'') AS department_name
    FROM instructors i
    LEFT JOIN departments d ON d.id = i.department_id
    WHERE i.id = ?
    LIMIT 1
  ");
  $stmt->bind_param("i", $instructorId);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  $stmt->close();
  return $row ?: null;
}

function cl_get_instructor_row(mysqli $conn, int $instructorId): ?array {
  $stmt = $conn->prepare("SELECT * FROM instructors WHERE id=? LIMIT 1");
  $stmt->bind_param("i", $instructorId);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  $stmt->close();
  return $row ?: null;
}

function cl_get_departments(mysqli $conn) {

  return $conn->query("SELECT id, name FROM departments ORDER BY name ASC");
}
