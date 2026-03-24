<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../config.php";
require_once __DIR__ . "/../../class/ProgramService.php";

AuthGuard::requireAdmin();

$db = new Database();
$conn = $db->connect();

$id = (int)($_GET["id"] ?? 0);
$svc = new ProgramService($conn);

$row = $svc->getProgram($id);
$departments = $svc->getDepartments();

if (!$row) {
  header("Location: /ConsultLink/public/admin/popup_add_program.php?msg=" . urlencode("Program not found.") . "&kind=err");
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
  <title>Edit Program</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-masterdata.css">
</head>
<body class="popup-page">
    <?php if ($msg): ?>
        <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
  <div class="card">
    <h3>Edit Program</h3>

    <form method="POST" action="/ConsultLink/handlers/admin_update_program.php">
      <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">

      <label>Department</label>
      <select name="department_id" required>
        <?php foreach ($departments as $d): ?>
          <option value="<?= (int)$d["id"] ?>" <?= ((int)$row["department_id"] === (int)$d["id"]) ? "selected" : "" ?>>
            <?= htmlspecialchars($d["name"]) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label>Program Name</label>
      <input name="name" value="<?= htmlspecialchars($row["name"]) ?>" required>

      <div class="row-actions">
        <a class="btn outline" href="/ConsultLink/public/admin/popup_add_program.php">Back</a>
        <button class="btn" type="submit">Save</button>
      </div>
    </form>
  </div>

  <script src="/ConsultLink/assets/js/admin-masterdata.js"></script>
</body>
</html>
