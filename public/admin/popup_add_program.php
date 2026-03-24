<?php
require_once __DIR__ . "/../../class/popup_add_program_query.php";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Program</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-masterdata.css">
</head>
<body class="popup-page">
    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
  <div class="card">
    <h3>Add Program</h3>
    <form method="POST" action="/ConsultLink/handlers/programs_handler.php">
      <input type="hidden" name="type" value="programs">
      <input type="hidden" name="action" value="add">
      <div class="form-row">
        <select name="department_id" required>
          <option value="">Select department</option>
          <?php while ($d = $departments->fetch_assoc()): ?>
            <option value="<?= (int)$d["id"] ?>"><?= htmlspecialchars($d["name"]) ?></option>
          <?php endwhile; ?>
        </select>
        <input name="name" placeholder="Program name" required>
        <button class="btn-primary" type="submit">Add</button>
      </div>
    </form>
  </div>
  <div class="card">
    <h3>Program List</h3>
    <table>
      <thead><tr><th>Department</th><th>Program</th><th>Created</th><th>Action</th></tr></thead>
      <tbody>
      <?php while ($p = $programs->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($p["department"]) ?></td>
          <td><?= htmlspecialchars($p["name"]) ?></td>
          <td><?= htmlspecialchars($p["created_at"] ?? "") ?></td>
          <td>
            <form method="POST" action="/ConsultLink/handlers/programs_handler.php" style="margin:0;">
              <input type="hidden" name="type" value="programs">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int)$p["id"] ?>">
              <a class="btn outline small" href="/ConsultLink/public/admin/popup_edit_program.php?id=<?= (int)$p["id"] ?>">Edit</a>
              <button class="btn-danger" data-confirm="Delete this program?" type="submit">Delete</button>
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
