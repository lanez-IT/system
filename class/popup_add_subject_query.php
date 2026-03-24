<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/../config.php";
AuthGuard::requireAdmin();

$db = new Database();
$conn = $db->connect();

$msg = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";

$departments = $conn->query("SELECT id, name FROM departments ORDER BY name ASC");

$programs = $conn->query("
  SELECT p.id, p.name, d.name AS department
  FROM programs p JOIN departments d ON d.id = p.department_id
  ORDER BY d.name ASC, p.name ASC
");

$sy = (int)($_GET["sy"] ?? (date("n") >= 8 ? (int)date("Y") : (int)date("Y") - 1));
$sem = (int)($_GET["sem"] ?? 1);

$subjects = $conn->query("
  SELECT s.id, s.subject_code, s.name,
         s.school_year_start, s.semester,
         d.name AS department, p.name AS program, s.created_at
  FROM subjects s
  LEFT JOIN departments d ON d.id = s.department_id
  LEFT JOIN programs p ON p.id = s.program_id
  ORDER BY s.subject_code ASC
");