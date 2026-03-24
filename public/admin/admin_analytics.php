<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../class/AdminDashboardService.php";
AuthGuard::requireAdmin();
$svc = new AdminDashboardService();
$sy = (int)($_GET['sy'] ?? (date('n') >= 8 ? date('Y') : date('Y') - 1));
$sem = (int)($_GET['sem'] ?? 1);
$overview = $svc->getAnalyticsOverviewSY($sy, $sem);
$topSubjects = $svc->getTopSubjectsSY($sy, $sem, 6);
$trend = $svc->getMonthlyBookingTrendSY($sy, $sem);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ConsultLink | Booking Analytics</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-dashboard.css" />
  <style>
    .mini-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin:16px 0}
    .mini-card{background:#fff;border-radius:16px;padding:18px;box-shadow:0 10px 25px rgba(15,23,42,.08)}
    .mini-card .num{font-size:1.8rem;font-weight:800;color:#1e40af}
    .trend-row{display:flex;align-items:center;gap:12px;margin:10px 0}
    .trend-bar{height:12px;border-radius:999px;background:linear-gradient(90deg,#4f46e5,#06b6d4);min-width:8px}
    .muted-sm{font-size:.92rem;color:#64748b}
  </style>
</head>
<body>
<main class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
    <div>
      <h1 style="margin:0;">Booking Analytics</h1>
      <div class="muted">School Year <?= (int)$sy ?>–<?= (int)($sy+1) ?> • <?= $sem === 1 ? '1st Semester' : '2nd Semester' ?></div>
    </div>
    <a class="btn" href="/ConsultLink/pages/admin_dashboard.php?sy=<?= $sy ?>&sem=<?= $sem ?>">← Back to Dashboard</a>
  </div>

  <section class="card" style="margin-top:16px;">
    <form method="get" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end;">
      <div>
        <label class="muted" style="display:block;font-weight:700;">School Year</label>
        <select name="sy" class="input">
          <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
            <option value="<?= $y ?>" <?= $y === $sy ? 'selected' : '' ?>>SY <?= $y ?>–<?= $y + 1 ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div>
        <label class="muted" style="display:block;font-weight:700;">Semester</label>
        <select name="sem" class="input">
          <option value="1" <?= $sem === 1 ? 'selected' : '' ?>>1st Sem</option>
          <option value="2" <?= $sem === 2 ? 'selected' : '' ?>>2nd Sem</option>
        </select>
      </div>
      <button class="btn primary" type="submit">Refresh</button>
    </form>
  </section>

  <section class="mini-grid">
    <div class="mini-card"><div class="muted-sm">Total Bookings</div><div class="num"><?= (int)$overview['total_bookings'] ?></div></div>
    <div class="mini-card"><div class="muted-sm">Unique Students</div><div class="num"><?= (int)$overview['unique_students'] ?></div></div>
    <div class="mini-card"><div class="muted-sm">Active Instructors</div><div class="num"><?= (int)$overview['active_instructors'] ?></div></div>
    <div class="mini-card"><div class="muted-sm">Consultation Hours</div><div class="num"><?= number_format((float)$overview['total_hours'], 1) ?></div></div>
  </section>

  <section class="grid" style="grid-template-columns:1.1fr .9fr;align-items:start;">
    <div class="card">
      <h2>Status Overview</h2>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Status</th><th>Total</th></tr></thead>
          <tbody>
            <tr><td>Pending</td><td><?= (int)$overview['pending_count'] ?></td></tr>
            <tr><td>Approved</td><td><?= (int)$overview['approved_count'] ?></td></tr>
            <tr><td>Rejected</td><td><?= (int)$overview['rejected_count'] ?></td></tr>
            <tr><td>Cancelled</td><td><?= (int)$overview['cancelled_count'] ?></td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <h2>Top Subjects</h2>
      <?php if (!$topSubjects): ?>
        <p class="muted">No subject activity found for this period.</p>
      <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Subject</th><th>Total Bookings</th></tr></thead>
            <tbody>
              <?php foreach ($topSubjects as $row): ?>
                <tr>
                  <td><?= htmlspecialchars(($row['subject_code'] ?? '-') . ' — ' . ($row['name'] ?? '')) ?></td>
                  <td><?= (int)$row['total_bookings'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <section class="card" style="margin-top:16px;">
    <h2>Monthly Trend</h2>
    <?php if (!$trend): ?>
      <p class="muted">No monthly trend data found for this period.</p>
    <?php else: ?>
      <?php $max = max(array_map(fn($r) => (int)$r['total_bookings'], $trend)); ?>
      <?php foreach ($trend as $row): ?>
        <?php $w = $max > 0 ? max(8, (int)(((int)$row['total_bookings'] / $max) * 100)) : 8; ?>
        <div class="trend-row">
          <div style="width:90px;font-weight:700;"><?= htmlspecialchars($row['ym']) ?></div>
          <div class="trend-bar" style="width:<?= $w ?>%"></div>
          <div><?= (int)$row['total_bookings'] ?> bookings</div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
