<?php
session_start();
header("Content-Type: application/json");

require_once __DIR__ . "/../class/BookingFormService.php";

$instructorId = (int)($_GET["instructor_id"] ?? 0);

$svc = new BookingFormService();

echo json_encode([
    "subjects" => $svc->getInstructorSubjects($instructorId)
]);