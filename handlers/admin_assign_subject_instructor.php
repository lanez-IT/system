<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/AdminDashboardService.php";
AuthGuard::requireAdmin();

$svc = new AdminDashboardService();

$instructorId = (int)($_POST["instructor_id"] ?? 0);
$subjectId = (int)($_POST["subject_id"] ?? 0);
$sy = (int)($_POST["sy"] ?? 0);
$sem = (int)($_POST["sem"] ?? 1);
$sectionId = isset($_POST["section_id"]) && $_POST["section_id"] !== "" ? (int)$_POST["section_id"] : null;

$res = $svc->assignInstructorSubjectTerm($instructorId, $subjectId, $sy, $sem, $sectionId);

$msg = $res["success"] ? ($res["message"] ?? "Assigned.") : ($res["error"] ?? "Failed.");
$kind = $res["success"] ? "ok" : "err";

header("Location: /ConsultLink/public/admin/popup_assign_subject_instructor.php?instructor_id=$instructorId&sy=$sy&sem=$sem&kind=$kind&msg=" . urlencode($msg));
exit;