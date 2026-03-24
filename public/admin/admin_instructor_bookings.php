<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../class/AdminDashboardService.php";

AuthGuard::requireAdmin();

$svc = new AdminDashboardService();
$staffId = (int)($_GET["staff_id"] ?? $_GET["instructor_id"] ?? 0);
$sy  = (int)($_GET["sy"] ?? (date("n") >= 8 ? date("Y") : date("Y") - 1));
$sem = (int)($_GET["sem"] ?? 1);

$rows = $svc->getUnifiedBookingsForStaffSY('instructor', $staffId, $sy, $sem);
$pageTitle = 'Instructor Booking Data';
$staffName = $rows[0]['staff_name'] ?? 'Instructor';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-dashboard.css" />
</head>
<body>
  <main class="wrap">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
      <h1 style="margin:0;"><?= htmlspecialchars($pageTitle) ?> — <?= htmlspecialchars($staffName) ?> (SY <?= (int)$sy ?>–<?= (int)($sy + 1) ?> • <?= $sem === 1 ? '1st Sem' : '2nd Sem' ?>)</h1>
      <a class="btn" href="/ConsultLink/pages/admin_dashboard.php?sy=<?= $sy ?>&sem=<?= $sem ?>">← Back</a>
    </div>

    <section class="card" style="margin-top:14px;">
      <?php if (empty($rows)): ?>
        <p class="muted">No bookings found.</p>
      <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Student ID</th>
                    <th>Email</th>
                    <th>Department</th>
                    <th>Program</th>
                    <th>Subject</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $b): ?>
                <tr>
                    <td><?= htmlspecialchars(trim((string)($b['student_name'] ?? '-'))) ?></td>
                    <td><?= htmlspecialchars($b['student_id_no'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($b['email'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($b['department_name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($b['program_name'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($b['subject_code'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($b['booking_date'] ?? '-') ?></td>
                    <td><?= htmlspecialchars(($b['start_time'] ?? '') . ' - ' . ($b['end_time'] ?? '')) ?></td>
                    <td class="status-<?= strtolower((string)($b['status'] ?? '')) ?>"><?= htmlspecialchars($b['status'] ?? '-') ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </main>
</body>
</html>
