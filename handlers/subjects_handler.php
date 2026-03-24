<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../class/SubjectService.php";

$db = new Database();
$conn = $db->connect();
$svc = new SubjectService($conn);

$action = $_POST["action"] ?? "";

function back($msg, $kind="ok") {
  header("Location: /ConsultLink/public/admin/popup_add_subject.php?msg=" . urlencode($msg) . "&kind=" . urlencode($kind));
  exit;
}

if ($action === "add") {
  $code = $_POST["subject_code"] ?? "";
  $name = $_POST["name"] ?? "";
  $dept = (int)($_POST["department_id"] ?? 0);
  $prog = (int)($_POST["program_id"] ?? 0);
  $sy   = isset($_POST["school_year_start"]) ? (int)$_POST["school_year_start"] : null;
  $sem  = isset($_POST["semester"]) ? (int)$_POST["semester"] : null;

  $res = $svc->add($code, $name, $dept, $prog, $sy, $sem);
  back($res["success"] ? ($res["message"] ?? "Subject added.") : ($res["error"] ?? "Failed."), $res["success"] ? "ok" : "err");
}

if ($action === "delete") {
  $ok = $svc->delete((int)($_POST["id"] ?? 0));
  back($ok ? "Deleted." : "Failed to delete.", $ok ? "ok" : "err");
}

back("Invalid action.", "err");
