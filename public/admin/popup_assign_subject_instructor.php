<?php
require_once __DIR__ . "/../../class/popup_assign_subject_instructor_query.php";
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-dashboard.css" />
  <link rel="stylesheet" href="/ConsultLink/assets/css/popup_assign_subject_instructor.css" />
</head>
<body>
  <div class="wrap">
    <h2 style="margin:0 0 10px;">Assign Subject (SY + Sem)</h2>

    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form class="row" method="GET" style="margin-bottom:12px;">
      <input type="hidden" name="instructor_id" value="<?= $instructorId ?>">
      <div>
        <label>School Year</label><br>
        <select name="sy">
          <?php for($y = date("Y"); $y >= date("Y") - 5; $y--): ?>
            <option value="<?= $y ?>" <?= $y == $sy ? "selected" : "" ?>>SY <?= $y ?>–<?= $y+1 ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div>
        <label>Semester</label><br>
        <select name="sem">
          <option value="1" <?= $sem===1?"selected":"" ?>>1st Sem</option>
          <option value="2" <?= $sem===2?"selected":"" ?>>2nd Sem</option>
        </select>
      </div>
      <button class="btn" type="submit">Load</button>
    </form>

    <form method="POST" action="/ConsultLink/handlers/admin_assign_subject_instructor.php" class="row">
      <input type="hidden" name="instructor_id" value="<?= $instructorId ?>">
      <input type="hidden" name="sy" value="<?= $sy ?>">
      <input type="hidden" name="sem" value="<?= $sem ?>">
      <input type="hidden" id="syInput" value="<?= $sy ?>">
      <input type="hidden" id="semInput" value="<?= $sem ?>">

      <div style="flex:1;min-width:240px;">
        <label>Subject</label><br>
        <select name="subject_id" id="subjectSelect" required style="width:100%;">
          <option value="">Choose Subject</option>
          <?php foreach($subjects as $s): ?>
            <option value="<?= (int)$s["id"] ?>">
              <?= htmlspecialchars($s["subject_code"] . " - " . $s["name"]) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <label class="muted" style="font-weight:700;">Section</label><br>
        <select name="section_id" id="sectionSelect" style="width:100%;">
          <option value="">No section</option>
        </select>
      </div>
        

      <button class="btn primary" type="submit">Add</button>
    </form>

    <div style="margin-top:14px;">
      <label><b>Assigned (this SY + Sem)</b></label><br>
      <?php if (empty($assigned)): ?>
        <div class="muted">None</div>
      <?php else: ?>
        <?php foreach($assigned as $a): ?>
          <span class="pill">
            <?= htmlspecialchars($a["subject_code"] . (($a["section_name"] ?? "-") !== "-" ? " • Section " . $a["section_name"] : "")) ?>
            <form method="POST" action="/ConsultLink/handlers/admin_remove_subject_instructor.php" style="display:inline;">
              <input type="hidden" name="instructor_id" value="<?= $instructorId ?>">
              <input type="hidden" name="subject_id" value="<?= (int)$a["id"] ?>">
              <input type="hidden" name="sy" value="<?= $sy ?>">
              <input type="hidden" name="sem" value="<?= $sem ?>">
              <button type="submit" title="Remove">✕</button>
            </form>
          </span>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
  <script defer src="/ConsultLink/assets/js/admin-assign-instructor-sections.js"></script>
</body>
</html>