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

$res = $svc->changePassword(
  $role,
  (int)($user['id'] ?? 0),
  (string)($_POST['current_password'] ?? ''),
  (string)($_POST['new_password'] ?? ''),
  (string)($_POST['confirm_password'] ?? '')
);

if (!empty($res['success'])) {
  $svc->refreshSession($role, (int)$user['id']);
}

header('Location: ' . $redirect . '?pwd_msg=' . urlencode($res['success'] ? $res['message'] : $res['error']) . '&pwd_kind=' . ($res['success'] ? 'ok' : 'err'));
exit;
