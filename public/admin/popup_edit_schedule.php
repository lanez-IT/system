<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../class/ScheduleService.php";

AuthGuard::requireAdmin();

$id = (int)($_GET["id"] ?? 0);

$svc = new ScheduleService();
$row = $svc->getOne($id);

if (!$row) {
  header("Location: /ConsultLink/public/admin/popup_add_schedule.php?msg=" . urlencode("Schedule not found.") . "&kind=err");
  exit;
}

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";

$returnUrl = "/ConsultLink/public/admin/popup_add_schedule.php?instructor_id=" . (int)$row["instructor_id"];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Schedule</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-manage-schedule.css">
  <script defer src="/ConsultLink/assets/js/admin-manage-schedule.js"></script>
</head>
<body class="popup-page">

    <?php if ($msg): ?>
        <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

<div class="card">
  <h3>Edit Schedule</h3>

  <div style="margin-bottom:10px;">
    <b>Instructor:</b> <?= htmlspecialchars($row["instructor_name"]) ?>
  </div>

  <form method="POST" action="/ConsultLink/handlers/admin_update_schedule.php">
    <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
    <input type="hidden" name="return" value="<?= htmlspecialchars($returnUrl) ?>">

    <div class="form-row">
      <input type="time" name="start_time" value="<?= htmlspecialchars($row["start_time"]) ?>" required>
      <input type="time" name="end_time" value="<?= htmlspecialchars($row["end_time"]) ?>" required>

      <select name="slot_minutes" required>
        <?php
          $slot = (int)$row["slot_minutes"];
          $slots = [15,20,30,45,60];
          foreach ($slots as $s) {
            $sel = ($s === $slot) ? "selected" : "";
            echo "<option value='{$s}' {$sel}>{$s} min</option>";
          }
        ?>
      </select>

      <button class="btn-primary" type="submit">Save</button>
      <a class="btn-secondary" href="<?= htmlspecialchars($returnUrl) ?>">Back</a>
    </div>
  </form>
</div>
</body>
</html>
