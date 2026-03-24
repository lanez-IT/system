<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../../class/StudentDashboardService.php";

$q = trim($_GET["q"] ?? "");

$svc = new StudentDashboardService();
$data = $svc->getInstructors($q, 50);

echo json_encode(["success" => true, "data" => $data]);