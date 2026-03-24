<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/SubjectService.php";

AuthGuard::requireAdmin();

function redirectBack(string $url, string $msg, string $kind): void {
    $sep = (strpos($url, '?') !== false) ? '&' : '?';
    header("Location: " . $url . $sep . "msg=" . urlencode($msg) . "&kind=" . urlencode($kind));
    exit;
}

$return = $_POST["return"] ?? ($_SERVER["HTTP_REFERER"] ?? "/ConsultLink/pages/admin_dashboard.php");

$id = (int)($_POST["id"] ?? 0);
$departmentId = (int)($_POST["department_id"] ?? 0);
$programId = (int)($_POST["program_id"] ?? 0);
$subjectCode = (string)($_POST["subject_code"] ?? "");
$name = (string)($_POST["name"] ?? "");


$school_year_start = isset($_POST["school_year_start"]) ? (int)$_POST["school_year_start"] : null;
$semester = isset($_POST["semester"]) ? (int)$_POST["semester"] : null;
// allow NULL if 0
$departmentId = $departmentId > 0 ? $departmentId : null;
$programId = $programId > 0 ? $programId : null;

$svc = new SubjectService();
$res = $svc->update($id, $departmentId, $programId, $subjectCode, $name, $school_year_start, $semester);

$msg  = !empty($res["success"]) ? ($res["message"] ?? "Subject updated.") : ($res["error"] ?? "Update failed.");
$kind = !empty($res["success"]) ? "ok" : "err";

redirectBack($return, $msg, $kind);
