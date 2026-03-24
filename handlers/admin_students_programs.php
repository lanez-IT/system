<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/AdminDashboardService.php";

AuthGuard::requireAdmin();

$deptId = (int)($_GET["department_id"] ?? 0);
$svc = new AdminDashboardService();

header("Content-Type: application/json; charset=UTF-8");
echo json_encode(["programs" => $deptId > 0 ? $svc->getProgramsByDepartment($deptId) : []]);