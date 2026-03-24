<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../class/AdminDashboardService.php";

AuthGuard::requireAdmin();

$admin = $_SESSION["admin"] ?? [];
$svc = new AdminDashboardService();

$deptId = (int)($_GET["department_id"] ?? 0);
$progId = (int)($_GET["program_id"] ?? 0);
$q      = trim((string)($_GET["q"] ?? ""));

$departments = $svc->getDepartments();
$students = $svc->listStudents($deptId ?: null, $progId ?: null, $q);

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin • Students</title>

  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-students.css" />
  <script defer src="/ConsultLink/assets/js/admin-students.js"></script>

  <!-- if you already use your modal css/js globally, keep those includes there instead -->
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-dashboard-modal.css" />
  <script defer src="/ConsultLink/assets/js/admin-dashboard-modal.js"></script>
</head>
<body>

<header class="topbar">
  <div>
    <h1 style="margin:0;">Students</h1>
    <div class="muted">Welcome, <?= htmlspecialchars($admin["full_name"] ?? "Admin") ?></div>
  </div>

  <div class="top-actions">
    <a class="btn" href="/ConsultLink/pages/admin_dashboard.php">Back</a>
  </div>
</header>

<main class="wrap">

  <?php if ($msg): ?>
    <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>

  <section class="card">
    <h2 style="margin:0 0 10px;">Filter Students</h2>

    <form class="filters" method="GET">
      <div class="field">
        <label>Department</label>
        <select name="department_id" id="deptSelect">
          <option value="0">All Departments</option>
          <?php foreach ($departments as $d): ?>
            <option value="<?= (int)$d["id"] ?>" <?= (int)$d["id"] === $deptId ? "selected" : "" ?>>
              <?= htmlspecialchars($d["name"]) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="field">
        <label>Program</label>
        <select name="program_id" id="progSelect" data-selected="<?= (int)$progId ?>">
          <option value="0">All Programs</option>
        </select>
      </div>

      <div class="field grow">
        <label>Search Student ID No.</label>
        <input class="input" type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="e.g. 2023-00123" />
      </div>

      <button class="btn primary" type="submit">Apply</button>
      <a class="btn" href="/ConsultLink/public/admin/admin_students.php">Reset</a>
    </form>
  </section>

  <section class="card">
    <div class="card-head">
      <h2 style="margin:0;">Student List</h2>
      <div class="muted"><?= count($students) ?> result(s)</div>
    </div>

    <?php if (empty($students)): ?>
      <p class="muted">No students found.</p>
    <?php else: ?>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Student ID No.</th>
              <th>Name</th>
              <th>Email</th>
              <th>Department</th>
              <th>Program</th>
              <th>Status</th>
              <th style="width:180px;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($students as $s): ?>
              <?php
                $name = trim(implode(" ", array_filter([
                  $s["first_name"] ?? "",
                  $s["middle_name"] ?? "",
                  $s["last_name"] ?? ""
                ])));
                $verified = (int)($s["is_verified"] ?? 0) === 1;
              ?>
              <tr>
                <td><?= htmlspecialchars($s["student_id_no"] ?? "-") ?></td>
                <td><?= htmlspecialchars($name !== "" ? $name : "-") ?></td>
                <td><?= htmlspecialchars($s["email"] ?? "-") ?></td>
                <td><?= htmlspecialchars($s["department_name"] ?? "-") ?></td>
                <td><?= htmlspecialchars($s["program_name"] ?? "-") ?></td>
                <td>
                  <span class="badge <?= $verified ? "ok" : "off" ?>">
                    <?= $verified ? "Verified" : "Pending" ?>
                  </span>
                </td>
                <td class="actions">
                  <!-- Enroll popup (you’ll create popup_enroll_student.php from earlier message) -->
                  <button class="btn small" type="button"
                    data-modal
                    data-title="Enroll Student"
                    data-url="/ConsultLink/public/admin/popup_enroll_student.php?student_id=<?= (int)$s["id"] ?>">
                    Enroll
                  </button>

                  <!-- Optional: view enrolled subjects (same popup page, just opens it) -->
                  <button class="btn small" type="button"
                    data-modal
                    data-title="Enrolled Subjects"
                    data-url="/ConsultLink/public/admin/popup_student_enrollments.php?student_id=<?= (int)$s["id"] ?>">
                    View
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- Your existing admin modal container (if your modal js expects it) -->
  <div class="admin-modal" id="adminModal" aria-hidden="true">
    <div class="admin-modal__backdrop" data-close></div>
    <div class="admin-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="adminModalTitle">
      <div class="admin-modal__head">
        <div class="admin-modal__title" id="adminModalTitle">Modal</div>
        <div class="admin-modal__headActions">
          <a class="admin-modal__link" id="adminModalOpenFull" href="#" target="_blank" rel="noopener"></a>
          <button class="admin-modal__close" type="button" data-close aria-label="Close">✕</button>
        </div>
      </div>
      <div class="admin-modal__body">
        <iframe class="admin-modal__frame" id="adminModalFrame" src="about:blank"></iframe>
      </div>
    </div>
  </div>

</main>
</body>
</html>