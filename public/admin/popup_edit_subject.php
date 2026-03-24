<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../class/SubjectService.php";
AuthGuard::requireAdmin();

$id = (int)($_GET["id"] ?? 0);
$svc = new SubjectService();
$row = $svc->getSubject($id);
$departments = $svc->getDepartments();

if (!$row) {
  header("Location: /ConsultLink/public/admin/popup_add_subject.php?msg=" . urlencode("Subject not found.") . "&kind=err");
  exit;
}

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Subject</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-masterdata.css">
  <script defer src="/ConsultLink/assets/js/admin-masterdata.js"></script>
</head>
<body class="popup-page">
    <?php if ($msg): ?>
  <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>
  <div class="card">
    <h3>Edit Subject</h3>

    <form method="POST" action="/ConsultLink/handlers/admin_update_subject.php">
      <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">

      <label>Department</label>
      <select name="department_id" id="departmentSelect">
        <option value="0">-- None --</option>
        <?php foreach ($departments as $d): ?>
          <option value="<?= (int)$d["id"] ?>" <?= ((int)$row["department_id"] === (int)$d["id"]) ? "selected" : "" ?>>
            <?= htmlspecialchars($d["name"]) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label>Program</label>
      <select name="program_id" id="programSelect" data-current="<?= (int)$row["program_id"] ?>">
        <option value="0">-- Select department first --</option>
      </select>

      <label>School Year</label>
      <select name="school_year_start" required>
        <?php
          $syNow = (date("n") >= 8 ? (int)date("Y") : (int)date("Y") - 1);
          $curSy = (int)($row["school_year_start"] ?? $syNow);
          for ($y = (int)date("Y"); $y >= (int)date("Y") - 5; $y--):
        ?>
          <option value="<?= $y ?>" <?= ($y === $curSy) ? "selected" : "" ?>>SY <?= $y ?>–<?= $y + 1 ?></option>
        <?php endfor; ?>
      </select>

      <label>Semester</label>
      <select name="semester" required>
        <?php $curSem = (int)($row["semester"] ?? 1); ?>
        <option value="1" <?= ($curSem === 1) ? "selected" : "" ?>>1st Sem</option>
        <option value="2" <?= ($curSem === 2) ? "selected" : "" ?>>2nd Sem</option>
      </select>

<label>Subject Code</label>
      <input name="subject_code" value="<?= htmlspecialchars($row["subject_code"]) ?>" required>

      <label>Subject Name</label>
      <input name="name" value="<?= htmlspecialchars($row["name"]) ?>" required>

      <div class="row-actions">
        <a class="btn outline" href="/ConsultLink/public/admin/popup_add_subject.php">Back</a>
        <button class="btn" type="submit">Save</button>
      </div>
    </form>
  </div>
</body>
</html>
