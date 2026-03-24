<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/ScheduleService.php";

AuthGuard::requireAdmin();

$svc = new ScheduleService();

$res = $svc->add(
    (int)$_POST["instructor_id"],
    $_POST["booking_date"],
    $_POST["start_time"],
    $_POST["end_time"],
    (int)$_POST["slot_minutes"]
);

$msg  = $res["success"] ? $res["message"] : $res["error"];
$kind = $res["success"] ? "ok" : "err";

header("Location: /ConsultLink/public/admin/popup_add_schedule.php?instructor_id="
    . (int)$_POST["instructor_id"]
    . "&msg=" . urlencode($msg)
    . "&kind=" . $kind);
exit;
