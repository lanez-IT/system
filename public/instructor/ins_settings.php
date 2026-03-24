<?php
session_start();
require_once __DIR__ . '/../../class/AuthGuard.php';
require_once __DIR__ . '/../../class/AccountSettingsService.php';
AuthGuard::requireInstructor();
$svc = new AccountSettingsService();
$role = 'instructor';
$user = $_SESSION['instructor'] ?? [];
$cfg = $svc->getRoleConfig($role);
$settings = $svc->getSettings($role, (int)($user['id'] ?? 0));
$settingsMsg = $_GET['settings_msg'] ?? '';
$settingsKind = $_GET['settings_kind'] ?? 'ok';
$pwdMsg = $_GET['pwd_msg'] ?? '';
$pwdKind = $_GET['pwd_kind'] ?? 'ok';
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ConsultLink | Instructor Settings</title>
<link rel="stylesheet" href="/ConsultLink/assets/css/account-settings.css">
</head><body>
<div class="wrap">
  <div class="top"><div><h1>Settings</h1><div class="helper">Update your security.</div></div><div class="actions"><a class="btn" href="<?= htmlspecialchars($cfg['dashboard_path']) ?>">← Dashboard</a><a class="btn primary" href="<?= htmlspecialchars($cfg['profile_path']) ?>">My Profile</a></div></div>
  <div class="grid settings-grid">
    <div class="card">
      <h2 class="section-title">Security</h2>
      <p class="subtle">Change your password regularly to keep your account safe.</p>
      <?php if ($pwdMsg): ?><div class="flash <?= $pwdKind === 'err' ? 'err' : 'ok' ?>"><?= htmlspecialchars($pwdMsg) ?></div><?php endif; ?>
      <form method="post" action="/ConsultLink/handlers/change_password.php">
        <div><label>Current Password</label><input type="password" name="current_password" required></div>
        <div><label>New Password</label><input type="password" name="new_password" required minlength="8"></div>
        <div><label>Confirm New Password</label><input type="password" name="confirm_password" required minlength="8"></div>
        <button class="btn primary" type="submit">Update Password</button>
      </form>
    </div>
  </div>
</div>
</body></html>
