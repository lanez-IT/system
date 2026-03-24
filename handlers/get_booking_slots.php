<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../class/BookingService.php";

$instructorId = (int)($_GET["instructor_id"] ?? 0);
$bookingDate  = trim($_GET["booking_date"] ?? "");

if ($instructorId <= 0 || $bookingDate === "") {
  echo json_encode(["success" => false, "error" => "Missing instructor_id or booking_date"]);
  exit;
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $bookingDate)) {
  echo json_encode(["success" => false, "error" => "Invalid booking_date"]);
  exit;
}

$svc = new BookingService();
$slots = $svc->getAvailableSlots($instructorId, $bookingDate);

echo json_encode(["success" => true, "slots" => $slots]);