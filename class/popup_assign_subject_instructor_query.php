<?php
require_once __DIR__ . "/AuthGuard.php";
require_once __DIR__ . "/AdminDashboardService.php";
AuthGuard::requireAdmin();

$svc = new AdminDashboardService();

$instructorId = (int)($_GET["instructor_id"] ?? 0);
$sy = (int)($_GET["sy"] ?? (date("n") >= 8 ? date("Y") : date("Y") - 1));
$sem = (int)($_GET["sem"] ?? 1);

$meta = $svc->getInstructorDeptProg($instructorId);

$deptId = (int)($meta["department_id"] ?? 0);
$progId = (int)($meta["program_id"] ?? 0);

$subjects = ($deptId > 0)
  ? $svc->getSubjectsByTermForDeptProg($sy, $sem, $deptId, $progId)
  : [];
$assigned = $svc->getInstructorSubjectsByTerm($instructorId, $sy, $sem);
$assignedIds = array_map(fn($x) => (int)$x["id"], $assigned);
$subjects = array_values(array_filter($subjects, fn($s) => !in_array((int)$s["id"], $assignedIds, true)));

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";