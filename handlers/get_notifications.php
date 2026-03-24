<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');
session_start();
require_once __DIR__ . '/../class/AccountSettingsService.php';
require_once __DIR__ . '/../class/NotificationService.php';

$acc = new AccountSettingsService();
$role = $acc->getCurrentRoleFromSession();
$user = $acc->getCurrentUser();
if (!$role || !$user) {
  http_response_code(401);
  echo json_encode(['success' => false, 'error' => 'Unauthorized']);
  exit;
}

$svc = new NotificationService();
$action = strtolower(trim((string)($_GET['action'] ?? 'list')));
$userId = (int)($user['id'] ?? 0);

if ($action === 'mark_read') {
  $svc->markAllRead($role, $userId);
}

$items = $svc->listForUser($role, $userId, 12);
$count = $svc->unreadCount($role, $userId);

echo json_encode(['success' => true, 'notifications' => $items, 'unread_count' => $count]);
