<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../class/ProgramService.php";

header("Content-Type: application/json; charset=UTF-8");

$deptId = (int)($_GET["department_id"] ?? 0);
if ($deptId <= 0) { echo json_encode([]); exit; }

$db = new Database();
$conn = $db->connect();
$svc = new ProgramService($conn);

echo json_encode($svc->byDepartment($deptId));
