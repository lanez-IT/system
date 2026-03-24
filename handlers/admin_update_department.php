<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../class/DepartmentService.php";

AuthGuard::requireAdmin();

function redirectBack(string $url, string $msg, string $kind): void {
    $sep = (strpos($url, "?") !== false) ? "&" : "?";
    header("Location: " . $url . $sep . "msg=" . urlencode($msg) . "&kind=" . urlencode($kind));
    exit;
}

$return = $_POST["return"] ?? ($_SERVER["HTTP_REFERER"] ?? "/ConsultLink/pages/admin_dashboard.php");

$id   = (int)($_POST["id"] ?? 0);
$name = (string)($_POST["name"] ?? "");

$db = new Database();
$conn = $db->connect();

$svc = new DepartmentService($conn);
$res = $svc->updateDepartment($id, $name);

$msg  = !empty($res["success"])
    ? ($res["message"] ?? "Department updated.")
    : ($res["error"] ?? "Update failed.");

$kind = !empty($res["success"]) ? "ok" : "err";

redirectBack($return, $msg, $kind);
