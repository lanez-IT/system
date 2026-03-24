<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../class/InstructorService.php";

AuthGuard::requireAdmin();

$id = (int)($_GET["id"] ?? 0);

$svc = new InstructorService();
$ins = $svc->getById($id);

if (!$ins) {
  header("Location: /ConsultLink/public/admin/popup_add_instructor.php?msg=" . urlencode("Instructor not found.") . "&kind=err");
  exit;
}

$departments = $svc->getDepartments();
$subjects    = $svc->getSubjects();

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Edit Instructor</title>

  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-edit-instructor.css" />
  <script defer src="/ConsultLink/assets/js/admin-edit-instructor.js"></script>
</head>
<body>
  <header class="topbar">
    <div>
      <h1>Edit Instructor</h1>
      <div class="muted">Update info, assign department/program/subjects, reset password</div>
    </div>
    <nav class="actions">
      <a class="btn" href="/ConsultLink/pages/admin_dashboard.php">Back</a>
    </nav>
  </header>

  <main class="wrap">
    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <section class="card">
      <h2>Instructor Details</h2>

      <form method="POST" action="/ConsultLink/handlers/admin_update_instructor.php" class="form">
        <input type="hidden" name="id" value="<?= (int)$ins["id"] ?>" />

        <div class="row">
          <div class="field">
            <label for="first_name">First Name</label>
            <input id="first_name" name="first_name" type="text" autocomplete="given-name"
                   value="<?= htmlspecialchars($ins["first_name"]) ?>" required />
          </div>
        
          <div class="field">
            <label for="middle_name">Middle Name</label>
            <input id="middle_name" name="middle_name" type="text" autocomplete="additional-name"
                   value="<?= htmlspecialchars($ins["middle_name"] ?? "") ?>" />
          </div>
        </div>
        
        <div class="row">  
          <div class="field">
            <label for="last_name">Last Name</label>
            <input id="last_name" name="last_name" type="text" autocomplete="family-name"
                   value="<?= htmlspecialchars($ins["last_name"]) ?>" required />
          </div>
          
          <div class="field">
            <label for="employee_id_no">Employee ID</label>
            <input id="employee_id_no" name="employee_id_no" type="text" autocomplete="username"
                   value="<?= htmlspecialchars($ins["employee_id_no"]) ?>" required />
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="email"
                   value="<?= htmlspecialchars($ins["email"]) ?>" required />
          </div>

          <div class="field">
            <label for="department_id">Department</label>
            <select id="department_id" name="department_id">
              <option value="0">-- None --</option>
              <?php foreach ($departments as $d): ?>
                <option value="<?= (int)$d["id"] ?>" <?= ((int)$ins["department_id"] === (int)$d["id"]) ? "selected" : "" ?>>
                  <?= htmlspecialchars($d["name"]) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="field">
          <label for="position">Position</label>
          <input id="position" name="position" type="text"
                 value="<?= htmlspecialchars($ins["position"] ?? "") ?>" required />
        </div>

        <div class="row">
          <div class="field">
            <label for="program_id">Program</label>
            <select id="program_id" name="program_id"
                    data-current-program="<?= (int)$ins["program_id"] ?>">
              <option value="0">-- Select department first --</option>
            </select>
          </div>
        </div>

        <button type="submit" class="btn primary">Save Changes</button>
      </form>
    </section>

    <section class="card">
      <h2>Reset Password</h2>
      <form method="POST" action="/ConsultLink/handlers/admin_reset_instructor_password.php" class="form">
        <input type="hidden" name="id" value="<?= (int)$ins["id"] ?>" />

        <div class="row">
          <div class="field">
            <label for="new_password">New Password</label>
            <input id="new_password" name="new_password" type="password" autocomplete="new-password" minlength="6" required />
          </div>
          <div class="field">
            <label for="confirm_new_password">Confirm Password</label>
            <input id="confirm_new_password" name="confirm_new_password" type="password" autocomplete="new-password" minlength="6" required />
          </div>
        </div>

        <button type="submit" class="btn" data-confirm="Reset this instructor's password?">Reset Password</button>
      </form>
    </section>
  </main>
</body>
</html>
