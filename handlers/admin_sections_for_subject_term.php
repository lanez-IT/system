<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/AdminDashboardService.php";

AuthGuard::requireAdmin();

$svc = new AdminDashboardService();

$subjectId = (int)($_GET["subject_id"] ?? 0);
$sy = (int)($_GET["sy"] ?? 0);
$sem = (int)($_GET["sem"] ?? 1);

header("Content-Type: application/json; charset=UTF-8");
echo json_encode([
  "sections" => ($subjectId > 0 && $sy > 0) ? $svc->getSectionsForSubjectTerm($subjectId, $sy, $sem) : []
]);
