<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../class/AdminDashboardService.php";
AuthGuard::requireAdmin();

$svc = new AdminDashboardService();

$studentId = (int)($_GET["student_id"] ?? 0);
$sy = (int)($_GET["sy"] ?? (date("n") >= 8 ? date("Y") : date("Y") - 1));
$sem = (int)($_GET["sem"] ?? 1);

$meta = $svc->getStudentDeptProg($studentId);
$deptId = (int)($meta["department_id"] ?? 0);
$progId = (int)($meta["program_id"] ?? 0);

$subjects = ($deptId > 0)
  ? $svc->getSubjectsByTermForDeptProg($sy, $sem, $deptId, $progId)
  : [];

$enrolled = $svc->getStudentEnrollmentsByTerm($studentId, $sy, $sem);

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-dashboard.css" />
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-students.css" />
</head>
<body>
  <div class="wrap">
    <h2 style="margin:0 0 10px;">Enroll Student (SY + Sem)</h2>

    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form class="row" method="GET" style="margin-bottom:12px;">
      <input type="hidden" name="student_id" value="<?= $studentId ?>">
      <div>
        <label class="muted" style="font-weight:700;">School Year</label><br>
        <select name="sy">
          <?php for($y=(int)date("Y"); $y >= (int)date("Y")-5; $y--): ?>
            <option value="<?= $y ?>" <?= $y===$sy?"selected":"" ?>>SY <?= $y ?>–<?= $y+1 ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div>
        <label class="muted" style="font-weight:700;">Semester</label><br>
        <select name="sem">
          <option value="1" <?= $sem===1?"selected":"" ?>>1st Sem</option>
          <option value="2" <?= $sem===2?"selected":"" ?>>2nd Sem</option>
        </select>
      </div>

      <button class="btn" type="submit">Load</button>
    </form>

    <?php if ($deptId <= 0): ?>
      <p class="muted">Student has no department set, so subjects can’t be filtered.</p>
    <?php endif; ?>

    <form class="row" method="POST" action="/ConsultLink/handlers/admin_enroll_student.php">
      <input type="hidden" name="student_id" value="<?= $studentId ?>">
      <input type="hidden" name="sy" value="<?= $sy ?>">
      <input type="hidden" name="sem" value="<?= $sem ?>">

      <div style="flex:1;min-width:260px;">
        <label class="muted" style="font-weight:700;">Subject</label><br>
        <select name="subject_id" id="subjectSelect" required style="width:100%;">
          <option value="">Choose Subject</option>
          <?php foreach($subjects as $s): ?>
            <option value="<?= (int)$s["id"] ?>">
              <?= htmlspecialchars($s["subject_code"] . " - " . $s["name"]) ?>
            </option>
          <?php endforeach; ?>
        </select>

<div style="height:10px;"></div>
        <label class="muted" style="font-weight:700;">Section</label><br>
        <select name="section_id" id="sectionSelect" style="width:100%;">
          <option value="">No section</option>
        </select>

        <input type="hidden" id="syInput" value="<?= $sy ?>">
        <input type="hidden" id="semInput" value="<?= $sem ?>">
        <script defer src="/ConsultLink/assets/js/admin-enroll-sections.js"></script>
      </div>

      <button class="btn primary" type="submit">Enroll</button>
    </form>

    <div style="margin-top:14px;">
      <label class="muted" style="font-weight:700;">Enrolled (this SY + Sem)</label><br>

      <?php if (empty($enrolled)): ?>
        <div class="muted">None</div>
      <?php else: ?>
        <?php foreach($enrolled as $e): ?>
          <span class="pill">
            <?= htmlspecialchars($e["subject_code"] . (($e["section_name"] ?? "-") !== "-" ? " • Section " . $e["section_name"] : "")) ?>
            <form method="POST" action="/ConsultLink/handlers/admin_unenroll_student.php">
              <input type="hidden" name="student_id" value="<?= $studentId ?>">
              <input type="hidden" name="subject_id" value="<?= (int)$e["id"] ?>">
              <input type="hidden" name="sy" value="<?= $sy ?>">
              <input type="hidden" name="sem" value="<?= $sem ?>">
              <button type="submit" title="Unenroll">✕</button>
            </form>
          </span>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>