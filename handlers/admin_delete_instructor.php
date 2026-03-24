<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/InstructorService.php";

AuthGuard::requireAdmin();

$id = (int)($_POST["id"] ?? 0);

$svc = new InstructorService();
$ok = $svc->delete($id);

$msg = $ok ? "Instructor deleted." : "Failed to delete instructor.";
$kind = $ok ? "ok" : "err";

header("Location: /ConsultLink/public/admin/popup_add_instructor.php?msg=" . urlencode($msg) . "&kind=" . $kind);
exit;
