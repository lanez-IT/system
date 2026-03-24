<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../class/AdminDashboardService.php";

AuthGuard::requireAdmin();

$svc = new AdminDashboardService();

$sy = (int)($_GET["sy"] ?? (date("n") >= 8 ? date("Y") : date("Y") - 1));
$sem = (int)($_GET["sem"] ?? 1);
$subjectId = (int)($_GET["subject_id"] ?? 0);

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";

$subjects = $svc->getSubjectsByTerm($sy, $sem);
$sections = $subjectId > 0 ? $svc->getSectionsForSubjectTerm($subjectId, $sy, $sem) : [];

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8"); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Manage Sections</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-dashboard.css" />
  <style>
    body{background:#fff;font-family:system-ui,Arial,sans-serif}
    .wrap{padding:14px}
    .row{display:flex;gap:10px;flex-wrap:wrap;align-items:end}
    .field{display:flex;flex-direction:column;gap:6px;min-width:220px}
    .field.grow{flex:1;min-width:260px}
    select,input{width:100%;padding:10px 12px;border:1px solid #e5e7eb;border-radius:10px;background:#fff}
    .list{margin-top:14px;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px 12px;border-bottom:1px solid #e5e7eb;text-align:left;font-size:14px}
    th{background:#f8fafc}
    .muted{color:#6b7280}
    .flash{margin-bottom:10px;padding:10px 12px;border-radius:12px;border:1px solid transparent}
    .flash.ok{background:#ecfdf5;border-color:#86efac;color:#166534}
    .flash.err{background:#fef2f2;border-color:#fecaca;color:#991b1b}
    .btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border-radius:10px;border:1px solid #cbd5e1;background:#fff;cursor:pointer;font-weight:700;text-decoration:none}
    .btn.primary{background:#2563eb;border-color:#2563eb;color:#fff}
  </style>
</head>
<body>
  <div class="wrap">
    <h2 style="margin:0 0 10px;">Manage Sections</h2>

    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= h($msg) ?></div>
    <?php endif; ?>

    <form method="GET" class="row" style="margin-bottom:12px;">
      <div class="field">
        <label class="muted" style="font-weight:700;">School Year</label>
        <select name="sy">
          <?php for ($y = (int)date("Y"); $y >= (int)date("Y") - 5; $y--): ?>
            <option value="<?= $y ?>" <?= $y === $sy ? "selected" : "" ?>>SY <?= $y ?>–<?= $y + 1 ?></option>
          <?php endfor; ?>
        </select>
      </div>

      <div class="field">
        <label class="muted" style="font-weight:700;">Semester</label>
        <select name="sem">
          <option value="1" <?= $sem === 1 ? "selected" : "" ?>>1st Sem</option>
          <option value="2" <?= $sem === 2 ? "selected" : "" ?>>2nd Sem</option>
        </select>
      </div>

      <div class="field grow">
        <label class="muted" style="font-weight:700;">Subject</label>
        <select name="subject_id" required>
          <option value="0">Choose Subject</option>
          <?php foreach ($subjects as $s): ?>
            <option value="<?= (int)$s["id"] ?>" <?= (int)$s["id"] === $subjectId ? "selected" : "" ?>>
              <?= h(($s["subject_code"] ?? "") . " - " . ($s["name"] ?? "")) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <button class="btn" type="submit">Load</button>
    </form>

    <?php if ($subjectId > 0): ?>
      <form method="POST" action="/ConsultLink/handlers/admin_add_section.php" class="row">
        <input type="hidden" name="subject_id" value="<?= $subjectId ?>">
        <input type="hidden" name="sy" value="<?= $sy ?>">
        <input type="hidden" name="sem" value="<?= $sem ?>">

        <div class="field grow">
          <label class="muted" style="font-weight:700;">New Section</label>
          <input type="text" name="section_name" placeholder="e.g. A, B, C, BSIT-1A" required />
        </div>

        <button class="btn primary" type="submit">Add Section</button>
      </form>

      <div class="list">
        <?php if (empty($sections)): ?>
          <div style="padding:12px;" class="muted">No sections yet for this subject and term.</div>
        <?php else: ?>
          <table>
            <thead><tr><th>Section</th></tr></thead>
            <tbody>
              <?php foreach ($sections as $sec): ?>
                <tr><td><?= h($sec["section_name"]) ?></td></tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <p class="muted">Select a School Year, Semester, and Subject first.</p>
    <?php endif; ?>
  </div>
</body>
</html>
