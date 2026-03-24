<?php
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/../config.php";

$instructorId = (int)($_GET["instructor_id"] ?? 0);
if ($instructorId <= 0) { echo json_encode([]); exit; }

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("
  SELECT id, instructor_id, day_of_week, start_time, end_time, slot_minutes, is_available
  FROM instructor_schedules
  WHERE instructor_id = ? AND is_available = 1
  ORDER BY day_of_week, start_time
");

$stmt->bind_param("i", $instructorId);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

echo json_encode($rows);
