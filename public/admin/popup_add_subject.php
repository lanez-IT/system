<?php
require_once __DIR__ . "/../../class/popup_add_subject_query.php";
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Subject</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-masterdata.css">
</head>
<body class="popup-page">
    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
  <div class="card">
    <h3>Add Subject</h3>
    <form method="POST" action="/ConsultLink/handlers/subjects_handler.php">
      <input type="hidden" name="type" value="subjects">
      <input type="hidden" name="action" value="add">

      <div class="form-row">
        <input name="subject_code" placeholder="Subject Code (e.g. IT101)" required>
        <input name="name" placeholder="Subject Description" required>
      </div>

      <div class="form-row">
        <select name="school_year_start" class="input" required>
          <?php for ($y = (int)date("Y"); $y >= (int)date("Y") - 5; $y--): ?>
            <option value="<?= $y ?>" <?= ($y === $sy) ? "selected" : "" ?>>SY <?= $y ?>–<?= $y + 1 ?></option>
          <?php endfor; ?>
        </select>

        <select name="semester" class="input" required>
          <option value="1" <?= ($sem === 1) ? "selected" : "" ?>>1st Sem</option>
          <option value="2" <?= ($sem === 2) ? "selected" : "" ?>>2nd Sem</option>
        </select>
      </div>

      <div class="form-row">
        <select name="department_id" required>
          <option value="0" >Select Department</option>
          <?php while ($d = $departments->fetch_assoc()): ?>
            <option value="<?= (int)$d["id"] ?>"><?= htmlspecialchars($d["name"]) ?></option>
          <?php endwhile; ?>
        </select>

        <select name="program_id" required>
          <option value="0" >Select Program</option>
          <?php while ($p = $programs->fetch_assoc()): ?>
            <option value="<?= (int)$p["id"] ?>"><?= htmlspecialchars($p["name"]) ?></option>
          <?php endwhile; ?>
        </select>

        <button class="btn-primary" type="submit">Add</button>
      </div>
    </form>
  </div>
  <div class="card">
    <h3>Subject List</h3>
    <table>
      <thead>
        <tr>
          <th>Code</th><th>Name</th><th>SY</th><th>Sem</th><th>Department</th><th>Program</th><th>Created</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($s = $subjects->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($s["subject_code"]) ?></td>
            <td><?= htmlspecialchars($s["name"]) ?></td>
            <td><?= htmlspecialchars(($s["school_year_start"] ?? "") !== "" ? ("SY " . $s["school_year_start"] . "–" . ((int)$s["school_year_start"] + 1)) : "-") ?></td>
            <td><?= htmlspecialchars(((int)($s["semester"] ?? 0) === 2) ? "2nd" : "1st") ?></td>
            <td><?= htmlspecialchars($s["department"] ?? "-") ?></td>
            <td><?= htmlspecialchars($s["program"] ?? "-") ?></td>
            <td><?= htmlspecialchars($s["created_at"] ?? "") ?></td>
            <td>
              <form method="POST" action="/ConsultLink/handlers/subjects_handler.php" style="margin:0;">
                <input type="hidden" name="type" value="subjects">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$s["id"] ?>">
                <a class="btn outline small" href="/ConsultLink/public/admin/popup_edit_subject.php?id=<?= (int)$s["id"] ?>">Edit</a>
                <button class="btn-danger" data-confirm="Delete this subject?" type="submit">Delete</button>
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
