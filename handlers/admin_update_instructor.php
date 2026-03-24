<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/InstructorService.php";

AuthGuard::requireAdmin();

$id = (int)($_POST["id"] ?? 0);

$svc = new InstructorService();
$res = $svc->updateInfo($id, $_POST);

$msg  = $res["success"] ? ($res["message"] ?? "Updated.") : ($res["error"] ?? "Failed.");
$kind = $res["success"] ? "ok" : "err";

header("Location: /ConsultLink/public/admin/admin_edit_instructor.php?id=" . $id . "&msg=" . urlencode($msg) . "&kind=" . $kind);
exit;
