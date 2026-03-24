<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/InstructorService.php";

AuthGuard::requireAdmin();

$id = (int)($_POST["id"] ?? 0);
$new = (string)($_POST["new_password"] ?? "");
$confirm = (string)($_POST["confirm_new_password"] ?? "");

if ($new !== $confirm) {
  header("Location: /ConsultLink/public/admin/admin_edit_instructor.php?id=" . $id . "&msg=" . urlencode("Passwords do not match.") . "&kind=err");
  exit;
}

$svc = new InstructorService();
$res = $svc->resetPassword($id, $new);

$msg  = $res["success"] ? ($res["message"] ?? "Password reset.") : ($res["error"] ?? "Failed.");
$kind = $res["success"] ? "ok" : "err";

header("Location: /ConsultLink/public/admin/admin_edit_instructor.php?id=" . $id . "&msg=" . urlencode($msg) . "&kind=" . $kind);
exit;
