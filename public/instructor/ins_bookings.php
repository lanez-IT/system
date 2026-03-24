<?php
session_start();
if (empty($_SESSION["instructor"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}
$ins = $_SESSION["instructor"];

require_once __DIR__ . "/../../class/InstructorBooking.php";
$svc = new InstructorBooking();

$status = $_GET["status"] ?? "pending";
$allowed = ["pending","approved","rejected","cancelled"];
if (!in_array($status, $allowed, true)) $status = "pending";

$counts = $svc->counts((int)$ins["id"]);
$rows = $svc->listByStatus((int)$ins["id"], $status);

$msg = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ConsultLink | Instructor Bookings</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/ins_bookings.css">
</head>
<body>

<div class="wrap">
  <div class="top">
    <h1>Bookings</h1>
    <a class="btn" href="/ConsultLink/pages/ins_dashboard.php">← Dashboard</a>
  </div>

  <?php if ($msg): ?>
    <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <div class="tabs">
    <a class="tab <?= $status==="pending"?"active":"" ?>" href="?status=pending">Pending (<?= (int)$counts["pending"] ?>)</a>
    <a class="tab <?= $status==="approved"?"active":"" ?>" href="?status=approved">Approved (<?= (int)$counts["approved"] ?>)</a>
    <a class="tab <?= $status==="rejected"?"active":"" ?>" href="?status=rejected">Rejected (<?= (int)$counts["rejected"] ?>)</a>
    <a class="tab <?= $status==="cancelled"?"active":"" ?>" href="?status=cancelled">Cancelled (<?= (int)$counts["cancelled"] ?>)</a>
  </div>

  <table>
    <thead>
      <tr>
        <th>Student</th>
        <th>Subject</th>
        <th>Section</th>
        <th>Enrolled</th>
        <th>Date</th>
        <th>Time</th>
        <th>Note</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="9" class="empty">No bookings found.</td></tr>
      <?php else: ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r["student_name"]) ?></td>
            <td><?= htmlspecialchars($r["subject_name"]) ?></td>
            <td><?= htmlspecialchars($r["section_name"] ?? "-") ?></td>
            <td><span class="enroll <?= ((int)($r["is_enrolled"] ?? 0) === 1) ? "ok" : "off" ?>"><?= ((int)($r["is_enrolled"] ?? 0) === 1) ? "Enrolled" : "Not enrolled" ?></span></td>
            <td><?= htmlspecialchars($r["booking_date"]) ?></td>
            <td><?= htmlspecialchars(substr($r["start_time"],0,5)) ?> - <?= htmlspecialchars(substr($r["end_time"],0,5)) ?></td>
            <td><?= htmlspecialchars($r["note"] ?? "") ?></td>
            <td><span class="pill <?= htmlspecialchars($r["status"]) ?>"><?= htmlspecialchars($r["status"]) ?></span></td>
            <td>
              <?php if ($r["status"] === "pending"): ?>
                <form class="actions" method="POST" action="/ConsultLink/handlers/ins_booking_action.php">
                  <input type="hidden" name="booking_id" value="<?= (int)$r["id"] ?>">
                  <button class="btn ok" name="action" value="approve" type="submit">Approve</button>
                  <button class="btn warn" name="action" value="reject" type="submit">Reject</button>
                  <button class="btn danger" name="action" value="cancel" type="submit">Cancel</button>
                </form>
              <?php elseif ($r["status"] === "approved"): ?>
                <form class="actions" method="POST" action="/ConsultLink/handlers/ins_booking_action.php">
                  <input type="hidden" name="booking_id" value="<?= (int)$r["id"] ?>">
                  <button class="btn danger" name="action" value="cancel" type="submit">Cancel</button>
                </form>
              <?php else: ?>
                <span class="muted">—</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>

</body>
</html>
