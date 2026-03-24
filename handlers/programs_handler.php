<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../class/ProgramService.php";

$db = new Database();
$conn = $db->connect();
$svc = new ProgramService($conn);

$action = $_POST["action"] ?? "";

function back($msg, $kind="ok") {
  header("Location: /ConsultLink/public/admin/popup_add_program.php?msg=" . urlencode($msg) . "&kind=" . urlencode($kind));
  exit;
}

if ($action === "add") {
  $dept = (int)($_POST["department_id"] ?? 0);
  $ok = $svc->add($dept, $_POST["name"] ?? "");
  back($ok ? "Program added." : "Failed (maybe duplicate).", $ok ? "ok" : "err");
}

if ($action === "delete") {
  $ok = $svc->delete((int)($_POST["id"] ?? 0));
  back($ok ? "Deleted." : "Failed to delete.", $ok ? "ok" : "err");
}

back("Invalid action.", "err");
