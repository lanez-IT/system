<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/ScheduleService.php";

AuthGuard::requireAdmin();

$svc = new ScheduleService();
$svc->delete((int)$_POST["id"]);

header("Location: /ConsultLink/public/admin/popup_add_schedule.php?instructor_id="
    . (int)$_POST["instructor_id"]);
exit;
