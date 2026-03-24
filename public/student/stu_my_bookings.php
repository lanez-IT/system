<?php
session_start();
if (empty($_SESSION["student"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}
$student = $_SESSION["student"];

require_once __DIR__ . "/../../class/StudentBookingService.php";

$svc = new StudentBookingService();
$rows = $svc->listMyBookings((int)$student["id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ConsultLink | My Bookings</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/stu_my_bookings.css">
</head>
<body>
<div class="wrap">
  <div class="card">
    <div class="head">
      <h1>My Bookings</h1>
      <a class="btn" href="/ConsultLink/public/student/stu_book_consultation.php">+ New Booking</a>
    </div>

    <table>
      <thead>
        <tr>
          <th>With</th>
          <th>Subject</th>
          <th>Date</th>
          <th>Time</th>
          <th>Status</th>
          <th>Note</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$rows): ?>
          <tr><td colspan="7" class="empty">No bookings yet.</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r["counterpart_name"] ?? "-") ?></td>
              <td><?= htmlspecialchars($r["topic_name"] ?? "-") ?></td>
              <td><?= htmlspecialchars($r["booking_date"]) ?></td>
              <td><?= htmlspecialchars(substr($r["start_time"],0,5)) ?> - <?= htmlspecialchars(substr($r["end_time"],0,5)) ?></td>
              <td><span class="pill <?= htmlspecialchars($r["status"]) ?>"><?= htmlspecialchars($r["status"]) ?></span></td>
              <td><?= htmlspecialchars($r["note"] ?? "") ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="links">
      <a href="/ConsultLink/pages/stu_dashboard.php">← Back to Dashboard</a>
    </div>
  </div>
</div>
</body>
</html>
