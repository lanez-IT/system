<?php
// /ConsultLink/handlers/get_subjects.php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../class/BookingService.php";

$instructorId = (int)($_GET["instructor_id"] ?? 0);

if ($instructorId <= 0) {
  echo json_encode(["success" => false, "error" => "Invalid instructor_id"]);
  exit;
}

$svc = new BookingService();
$subjects = $svc->getSubjectsForInstructor($instructorId);

echo json_encode(["success" => true, "subjects" => $subjects]);