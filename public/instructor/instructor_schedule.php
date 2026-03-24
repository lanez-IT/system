<?php
require_once __DIR__ . "/../../class/ScheduleService.php";
session_start();

if (empty($_SESSION["instructor"])) {
    header("Location: /ConsultLink/pages/login.php");
    exit;
}

$instructor = $_SESSION["instructor"];
$svc = new ScheduleService();
$list = $svc->getByInstructor((int)$instructor["id"]);

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>My Schedule</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/schedule.css">
  <script defer src="/ConsultLink/assets/js/schedule.js"></script>
</head>
<body>
  
<div class="container">
<header class="topbar">
    <div>
       <h1>My Consultation Schedule</h1>
    </div>
    <nav class="actions">
      <a class="btn" href="/ConsultLink/pages/ins_dashboard.php">Back</a>
    </nav>
  </header>



  <?php if ($msg): ?>
    <div class="flash <?= $kind === "err" ? "err":"ok" ?>">
      <?= htmlspecialchars($msg) ?>
    </div>
  <?php endif; ?>

  <div class="card">
    <h2>Add Schedule</h2>

    <form method="POST" action="/ConsultLink/handlers/instructor_add_schedule.php">
      <input type="hidden" name="instructor_id" value="<?= (int)$instructor["id"] ?>">

      <input type="date" name="booking_date" required>

      <label>Start Time</label>
      <input type="time" name="start_time" required>

      <label>End Time</label>
      <input type="time" name="end_time" required>

      <label>Slot (minutes)</label>
      <input type="number" name="slot_minutes" value="30" min="5" required>

      <button type="submit">Add Schedule</button>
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
              <form method="POST" action="/ConsultLink/handlers/instructor_delete_schedule.php">
                <input type="hidden" name="id" value="<?= (int)$s["id"] ?>">
                <button data-confirm="Delete this schedule?">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>

  </div>

</div>
</body>
</html>
