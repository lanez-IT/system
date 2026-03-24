<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../class/ScheduleService.php";

AuthGuard::requireAdmin();

$svc = new ScheduleService();
$instructors = $svc->getAllInstructors();

$selectedId = (int)($_GET["instructor_id"] ?? 0);
$list = $selectedId ? $svc->getByInstructor($selectedId) : [];

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Schedule</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-manage-schedule.css">
</head>
<body class="popup-page">
    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
  <div class="card">
    <h3>Add Schedule</h3>

    <form method="POST" action="/ConsultLink/handlers/admin_add_schedule.php">
      <div class="form-row">
        <select name="instructor_id" required>
          <option value="">Select Instructor</option>
          <?php foreach ($instructors as $i): ?>
            <option value="<?= (int)$i["id"] ?>"><?= htmlspecialchars($i["full_name"] ?? $i["name"] ?? $i["instructor_name"] ?? "") ?></option>
          <?php endforeach; ?>
        </select>

        <input type="date" name="booking_date" required>
      </div>

      <div class="form-row">
        <input type="time" name="start_time" required>
        <input type="time" name="end_time" required>

        <select name="slot_minutes" required>
          <option value="15">15 min</option>
          <option value="20">20 min</option>
          <option value="30" selected>30 min</option>
          <option value="45">45 min</option>
          <option value="60">60 min</option>
        </select>

        <button class="btn-primary" type="submit">Add</button>
      </div>
    </form>
  </div>

 <div class="card">
    <h2>Existing Schedule</h2>

    <?php if (empty($list)): ?>
      <p>No schedule yet.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Date</th>
            <th>Start</th>
            <th>End</th>
            <th>Slot</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($list as $s): ?>
            <tr>
              <td><?= htmlspecialchars($s["booking_date"]) ?></td>
              <td><?= htmlspecialchars($s["start_time"]) ?></td>
              <td><?= htmlspecialchars($s["end_time"]) ?></td>
              <td><?= (int)$s["slot_minutes"] ?> mins</td>
              <td>
                <form method="POST" action="/ConsultLink/handlers/admin_delete_schedule.php">
                  <input type="hidden" name="id" value="<?= (int)$s["id"] ?>">
                  <input type="hidden" name="instructor_id" value="<?= $selectedId ?>">
                  <a class="btn-secondary" href="/ConsultLink/public/admin/popup_edit_schedule.php?id=<?= (int)$s["id"] ?>">Edit</a>
                  <button data-confirm="Delete this schedule?">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <script defer src="/ConsultLink/assets/js/admin-manage-schedule.js"></script>
</body>
</html>
