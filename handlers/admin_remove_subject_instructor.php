<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/AdminDashboardService.php";
AuthGuard::requireAdmin();

$svc = new AdminDashboardService();

$instructorId = (int)($_POST["instructor_id"] ?? 0);
$subjectId = (int)($_POST["subject_id"] ?? 0);
$sy = (int)($_POST["sy"] ?? 0);
$sem = (int)($_POST["sem"] ?? 1);

$ok = $svc->removeInstructorSubjectTerm($instructorId, $subjectId, $sy, $sem);

$kind = $ok ? "ok" : "err";
$msg = $ok ? "Removed." : "Failed to remove.";

header("Location: /ConsultLink/public/admin/popup_assign_subject_instructor.php?instructor_id=$instructorId&sy=$sy&sem=$sem&kind=$kind&msg=" . urlencode($msg));
exit;