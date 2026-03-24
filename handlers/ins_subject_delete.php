<?php
session_start();
if (empty($_SESSION["instructor"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}

require_once __DIR__ . "/../class/InstructorSubjectService.php";
$svc = new InstructorSubjectService();

$insId = (int)($_SESSION["instructor"]["id"] ?? 0);
$subjectId = (int)($_POST["subject_id"] ?? 0);

$res = $svc->unassign($insId, $subjectId);

$q = http_build_query([
  "msg" => $res["success"] ? ($res["message"] ?? "Removed") : ($res["error"] ?? "Failed"),
  "kind" => $res["success"] ? "ok" : "err",
]);

header("Location: /ConsultLink/public/instructor/ins_subjects.php?$q");
exit;