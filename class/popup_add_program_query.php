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
  SELECT p.id, p.name, p.created_at, d.name AS department
  FROM programs p
  JOIN departments d ON d.id = p.department_id
  ORDER BY d.name ASC, p.name ASC
");