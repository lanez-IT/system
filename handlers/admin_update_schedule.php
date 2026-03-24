<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/ScheduleService.php";

AuthGuard::requireAdmin();

function redirectBack(string $url, string $msg, string $kind): void {
    $sep = (strpos($url, '?') !== false) ? '&' : '?';
    header("Location: " . $url . $sep . "msg=" . urlencode($msg) . "&kind=" . urlencode($kind));
    exit;
}

$return = $_POST["return"] ?? ($_SERVER["HTTP_REFERER"] ?? "/ConsultLink/pages/admin_dashboard.php");

$id = (int)($_POST["id"] ?? 0);
$bookingDate = (string)($_POST["booking_date"] ?? "");
$startTime = (string)($_POST["start_time"] ?? "");
$endTime = (string)($_POST["end_time"] ?? "");
$slotMinutes = (int)($_POST["slot_minutes"] ?? 30);

$svc = new ScheduleService();
$res = $svc->update(
    $id,
    $bookingDate,
    $startTime,
    $endTime,
    $slotMinutes
);

$msg  = !empty($res["success"]) ? ($res["message"] ?? "Schedule updated.") : ($res["error"] ?? "Update failed.");
$kind = !empty($res["success"]) ? "ok" : "err";

redirectBack($return, $msg, $kind);
