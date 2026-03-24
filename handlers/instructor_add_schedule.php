<?php
require_once __DIR__ . "/../class/ScheduleService.php";
session_start();

if (empty($_SESSION["instructor"])) {
    header("Location: /ConsultLink/pages/login.php");
    exit;
}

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

header("Location: /ConsultLink/public/instructor/instructor_schedule.php?msg=" . urlencode($msg) . "&kind=" . $kind);
exit;
