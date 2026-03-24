<?php
declare(strict_types=1);

session_start();
header("Content-Type: application/json; charset=UTF-8");

if (empty($_SESSION["student"])) {
  http_response_code(401);
  echo json_encode(["success" => false, "error" => "Unauthorized"]);
  exit;
}

require_once __DIR__ . "/../class/BookingFormService.php";

$studentId = (int)($_SESSION["student"]["id"] ?? 0);
$subjectId = (int)($_GET["subject_id"] ?? 0);
$bookingDate = trim((string)($_GET["booking_date"] ?? ""));

$svc = new BookingFormService();

echo json_encode([
  "success" => true,
  "sections" => $svc->getSectionsForStudentSubjectOnDate($studentId, $subjectId, $bookingDate)
]);