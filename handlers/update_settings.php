<?php
declare(strict_types=1);

session_start();
require_once __DIR__ . '/../class/AccountSettingsService.php';

$svc = new AccountSettingsService();
$role = $svc->getCurrentRoleFromSession();
$user = $svc->getCurrentUser();

if (!$role || !$user) {
  header('Location: /ConsultLink/pages/login.php');
  exit;
}

$cfg = $svc->getRoleConfig($role);
$redirect = $cfg['settings_path'] ?? '/ConsultLink/pages/login.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: ' . $redirect);
  exit;
}

$res = $svc->saveSettings($role, (int)($user['id'] ?? 0), [
  'email_notifications' => isset($_POST['email_notifications']) ? 1 : 0,
  'booking_notifications' => isset($_POST['booking_notifications']) ? 1 : 0,
  'marketing_notifications' => isset($_POST['marketing_notifications']) ? 1 : 0,
  'theme_preference' => (string)($_POST['theme_preference'] ?? 'system'),
  'timezone' => (string)($_POST['timezone'] ?? 'Asia/Manila'),
]);

header('Location: ' . $redirect . '?settings_msg=' . urlencode($res['success'] ? $res['message'] : $res['error']) . '&settings_kind=' . ($res['success'] ? 'ok' : 'err'));
exit;
