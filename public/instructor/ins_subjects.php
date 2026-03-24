<?php
session_start();
if (empty($_SESSION["instructor"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}
$ins = $_SESSION["instructor"];

require_once __DIR__ . "/../../class/InstructorSubjectService.php";
$svc = new InstructorSubjectService();

$assigned = $svc->listAssigned((int)$ins["id"]);
$available = $svc->listAvailableToAdd((int)$ins["id"]);

$msg = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ConsultLink | Manage Subjects</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/instructor_subjects.css">
</head>
<body>
  <div class="wrap">
    <div class="top">
      <h1 style="margin:0;">My Subjects</h1>
      <a class="btn" href="/ConsultLink/pages/ins_dashboard.php">← Dashboard</a>
    </div>

    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

      <div class="card">

        <?php if (!$assigned): ?>
          <div class="muted">No assigned subjects yet.</div>
        <?php else: ?>
          <table>
            <thead>
              <tr><th>Code</th><th>Name</th><th>Section</th><th>Action</th></tr>
            </thead>
            <tbody>
              <?php foreach ($assigned as $s): ?>
                <tr>
                  <td><?= htmlspecialchars($s["subject_code"]) ?></td>
                  <td><?= htmlspecialchars($s["name"]) ?></td>
                  <td><?= htmlspecialchars($s["section_name"]) ?></td>
                  <td>
                    <form class="actions" method="POST" action="/ConsultLink/handlers/ins_subject_delete.php">
                      <input type="hidden" name="subject_id" value="<?= (int)$s["id"] ?>">
                      <button class="btn danger" type="submit">Remove</button>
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