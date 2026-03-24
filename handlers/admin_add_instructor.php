<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/InstructorService.php";

AuthGuard::requireAdmin();

$svc = new InstructorService();
$res = $svc->create($_POST);

if (!empty($res["success"])) {
    header("Location: /ConsultLink/public/admin/popup_add_instructor.php?msg=" . urlencode($res["message"]) . "&kind=ok");
    exit;
}

header("Location: /ConsultLink/public/admin/popup_add_instructor.php?msg=" . urlencode($res["error"] ?? "Failed.") . "&kind=err");
exit;
