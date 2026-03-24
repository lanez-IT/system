<?php
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../class/DepartmentService.php";

$db = new Database();
$conn = $db->connect();
$svc = new DepartmentService($conn);

$action = $_POST["action"] ?? "";

function back($msg, $kind="ok") {
  header("Location: /ConsultLink/public/admin/popup_add_department.php?msg=" . urlencode($msg) . "&kind=" . urlencode($kind));
  exit;
}

if ($action === "add") {
  $ok = $svc->add($_POST["name"] ?? "");
  back($ok ? "Department added." : "Failed (maybe duplicate).", $ok ? "ok" : "err");
}

if ($action === "delete") {
  $ok = $svc->delete((int)($_POST["id"] ?? 0));
  back($ok ? "Deleted." : "Failed to delete.", $ok ? "ok" : "err");
}

back("Invalid action.", "err");
