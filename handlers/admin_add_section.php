<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/AdminDashboardService.php";

AuthGuard::requireAdmin();

$svc = new AdminDashboardService();

$subjectId = (int)($_POST["subject_id"] ?? 0);
$sy = (int)($_POST["sy"] ?? 0);
$sem = (int)($_POST["sem"] ?? 1);
$sectionName = trim((string)($_POST["section_name"] ?? ""));

$res = $svc->addSection($subjectId, $sy, $sem, $sectionName);

$msg = $res["success"] ? ($res["message"] ?? "Section added.") : ($res["error"] ?? "Failed.");
$kind = $res["success"] ? "ok" : "err";

header("Location: /ConsultLink/public/admin/popup_manage_sections.php?subject_id={$subjectId}&sy={$sy}&sem={$sem}&kind={$kind}&msg=" . urlencode($msg));
exit;
