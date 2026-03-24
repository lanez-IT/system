<?php
session_start();
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../config.php";
require_once __DIR__ . "/../../class/DepartmentService.php";

AuthGuard::requireAdmin();

$id = (int)($_GET["id"] ?? 0);

if ($id <= 0) {
  header("Location: /ConsultLink/public/admin/popup_add_department.php?msg=" . urlencode("Invalid department.") . "&kind=err");
  exit;
}

$db = new Database();
$conn = $db->connect();

$svc = new DepartmentService($conn);
$dept = $svc->getDepartment($id);

if (!$dept) {
  header("Location: /ConsultLink/public/admin/popup_add_department.php?msg=" . urlencode("Department not found.") . "&kind=err");
  exit;
}

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Department</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-masterdata.css" />
</head>
<body class="popup-page">

<?php if ($msg): ?>
  <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="card">
  <h3>Edit Department</h3>

  <form method="POST" action="/ConsultLink/handlers/admin_update_department.php">
    <input type="hidden" name="id" value="<?= (int)$dept["id"] ?>">
    <input type="hidden" name="return" value="/ConsultLink/public/admin/popup_add_department.php">

    <label>Department Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($dept["name"]) ?>" required />

    <div class="row-actions">
      <a class="btn outline" href="/ConsultLink/public/admin/popup_add_department.php">Back</a>
      <button class="btn" type="submit">Save</button>
    </div>
  </form>
</div>

<script src="/ConsultLink/assets/js/admin-masterdata.js"></script>
</body>
</html>
