<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../config.php";

$db = new Database();
$conn = $db->connect();

$msg = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";

$rows = $conn->query("SELECT id, name, created_at FROM departments ORDER BY name ASC");

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Department</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-masterdata.css">
</head>
<body class="popup-page">
    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
  <div class="card">
    <h3>Add Department</h3>
    <form method="POST" action="/ConsultLink/handlers/departments_handler.php">
      <input type="hidden" name="type" value="departments">
      <input type="hidden" name="action" value="add">
      <div class="form-row">
        <input name="name" placeholder="Department name" required>
        <button class="btn-primary" type="submit">Add</button>
      </div>
    </form>
  </div>
  <div class="card">
    <h3>Department List</h3>
    <table>
      <thead><tr><th>Name</th><th>Created</th><th>Action</th></tr></thead>
      <tbody>
      <?php while ($r = $rows->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($r["name"]) ?></td>
          <td><?= htmlspecialchars($r["created_at"] ?? "") ?></td>
          <td>
            <form method="POST" action="/ConsultLink/handlers/departments_handler.php" style="margin:0;">
              <input type="hidden" name="type" value="departments">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
              <a class="btn outline small" href="/ConsultLink/public/admin/popup_edit_department.php?id=<?= (int)$r["id"] ?>">Edit</a>
              <button class="btn-danger" data-confirm="Delete this department?" type="submit">Delete</button>
            </form>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <script defer src="/ConsultLink/assets/js/admin-masterdata.js"></script>

</body>
</html>
