<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../class/StudentDashboardService.php";

$id = (int)($_GET["id"] ?? 0);
if ($id <= 0) { echo json_encode([]); exit; }

$svc = new StudentDashboardService();
echo json_encode($svc->getInstructorSchedule($id));