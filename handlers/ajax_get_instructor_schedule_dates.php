<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config.php";

$instructorId = (int)($_GET["id"] ?? 0);
if ($instructorId <= 0) {
  echo json_encode([]);
  exit;
}

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("
  SELECT
    booking_date,
    MIN(start_time) AS start_time,
    MAX(end_time) AS end_time,
    MAX(slot_minutes) AS slot_minutes
  FROM instructor_schedules
  WHERE instructor_id = ?
    AND is_available = 1
    AND booking_date >= CURDATE()
  GROUP BY booking_date
  ORDER BY booking_date ASC
");
$stmt->bind_param("i", $instructorId);
$stmt->execute();
$res = $stmt->get_result();

$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;

$stmt->close();
echo json_encode($rows);