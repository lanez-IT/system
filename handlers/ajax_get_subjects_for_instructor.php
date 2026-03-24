<?php
declare(strict_types=1);

session_start();
header("Content-Type: application/json; charset=UTF-8");

if (empty($_SESSION["student"])) {
  http_response_code(401);
  echo json_encode([
    "success" => false,
    "error" => "Unauthorized"
  ]);
  exit;
}

require_once __DIR__ . "/../class/BookingService.php";

$studentId = (int)($_SESSION["student"]["id"] ?? 0);
$instructorId = (int)($_GET["instructor_id"] ?? 0);

if ($studentId <= 0 || $instructorId <= 0) {
  echo json_encode([
    "success" => true,
    "subjects" => []
  ]);
  exit;
}

$svc = new BookingService();
$subjects = $svc->getSubjectsForStudentByInstructor($studentId, $instructorId);

echo json_encode([
  "success" => true,
  "subjects" => $subjects
]);