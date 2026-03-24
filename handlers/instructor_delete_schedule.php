<?php
require_once __DIR__ . "/../class/ScheduleService.php";
session_start();

if (empty($_SESSION["instructor"])) {
    header("Location: /ConsultLink/pages/login.php");
    exit;
}

$svc = new ScheduleService();
$svc->delete((int)$_POST["id"]);

header("Location: /ConsultLink/public/instructor/instructor_schedule.php");
exit;
