<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../class/InstructorService.php";

$svc = new InstructorService();

$departments = $svc->getDepartments();
$subjects    = $svc->getSubjects();
$list        = $svc->listAll();

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Instructor</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-instructors.css" />
</head>
<body class="popup-page">
    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
  <main class="wrap">
    <section class="card">
      <h2>Add Instructor</h2>

      <form class="form" method="POST" action="/ConsultLink/handlers/admin_add_instructor.php">
        <div class="row">
          <div class="field">
            <label for="first_name">First Name</label>
            <input id="first_name" name="first_name" type="text" required />
          </div>

          <div class="field">
            <label for="middle_name">Middle Name</label>
            <input id="middle_name" name="middle_name" type="text" />
          </div>
      </div>

        <div class="row">
          <div class="field">
            <label for="last_name">Last Name</label>
            <input id="last_name" name="last_name" type="text" required />
          </div>
        
        <div class="field">
            <label for="employee_id_no">Employee ID</label>
            <input id="employee_id_no" name="employee_id_no" type="text" required />
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required />
          </div>

          <div class="field">
            <label for="password">Temporary Password</label>
            <input id="password" name="password" type="password" minlength="6" required />
          </div>
        </div>

        <div class="row">
          <div class="field">
            <label for="department_id">Department</label>
            <select id="department_id" name="department_id">
              <option value="0">-- None --</option>
              <?php foreach ($departments as $d): ?>
                <option value="<?= (int)$d["id"] ?>"><?= htmlspecialchars($d["name"]) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="field">
            <label for="program_id">Program</label>
            <select id="program_id" name="program_id">
              <option value="0">-- Select department first --</option>
            </select>
          </div>
        </div>

        <div class="field">
          <label for="position">Position</label>
          <input id="position" name="position" type="text" required />
        </div>

        <button class="btn primary" type="submit">Add Instructor</button>
      </form>
    </section>
  </main>

  <script defer src="/ConsultLink/assets/js/admin-instructors.js"></script>
</body>
</html>
