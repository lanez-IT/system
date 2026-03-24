<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/AdminDashboardService.php";
AuthGuard::requireAdmin();

$svc = new AdminDashboardService();

$studentId = (int)($_POST["student_id"] ?? 0);
$subjectId = (int)($_POST["subject_id"] ?? 0);
$sy = (int)($_POST["sy"] ?? 0);
$sem = (int)($_POST["sem"] ?? 1);

$ok = $svc->unenrollStudentFromSubject($studentId, $subjectId, $sy, $sem);

$msg = $ok ? "Unenrolled." : "Failed to unenroll.";
$kind = $ok ? "ok" : "err";

header("Location: /ConsultLink/public/admin/popup_enroll_student.php?student_id=$studentId&sy=$sy&sem=$sem&kind=$kind&msg=" . urlencode($msg));
exit;