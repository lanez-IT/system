<?php
session_start();
if (empty($_SESSION["student"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}

require_once __DIR__ . "/../../config.php";
require_once __DIR__ . "/../../class/student_profile_queries.php";

$db = new Database();
$conn = $db->connect();

$studentId = (int)($_SESSION["student"]["id"] ?? 0);

$me = cl_get_student_row($conn, $studentId);
if (!$me) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}

$departments = cl_get_departments($conn);

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ConsultLink | Edit Profile</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/student_update_profile.css">
</head>
<body data-current-program-id="<?= (int)($me["program_id"] ?? 0) ?>">
  <div class="wrap">
    <div class="top">
      <h1 class="h1">Edit Profile</h1>
      <a href="/ConsultLink/public/student/stu_profile.php">← Back</a>
    </div>

    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <form action="/ConsultLink/handlers/stu_update_profile.php" method="POST" enctype="multipart/form-data">
      <div class="avatarRow">
        <img class="avatar" src="<?= htmlspecialchars($me["avatar_url"] ?: "/ConsultLink/assets/img/default_avatar.png") ?>" alt="Avatar">
        <div style="flex:1;">
          <label style="margin:0 0 6px;">Profile Image</label>
          <input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp">
          <div class="subtle">Max 2MB. JPG/PNG/WebP.</div>
        </div>
      </div>

      <div class="row">
        <div>
          <label>First Name</label>
          <input name="first_name" value="<?= htmlspecialchars($me["first_name"] ?? "") ?>" required>
        </div>
        <div>
          <label>Last Name</label>
          <input name="last_name" value="<?= htmlspecialchars($me["last_name"] ?? "") ?>" required>
        </div>
      </div>

      <label>Middle Name (optional)</label>
      <input name="middle_name" value="<?= htmlspecialchars($me["middle_name"] ?? "") ?>">

      <label>Student ID No.</label>
      <input name="student_id_no" value="<?= htmlspecialchars($me["student_id_no"] ?? "") ?>" required>

      <label>Department</label>
      <select id="department_id" name="department_id" required>
        <option value="">Choose Department</option>
        <?php while ($d = $departments->fetch_assoc()): ?>
          <option value="<?= (int)$d["id"] ?>" <?= ((int)($me["department_id"] ?? 0) === (int)$d["id"]) ? "selected" : "" ?>>
            <?= htmlspecialchars($d["name"]) ?>
          </option>
        <?php endwhile; ?>
      </select>

      <label>Program</label>
      <select id="program_id" name="program_id" required>
        <option value="">Choose Program</option>
      </select>

      <button class="btn" type="submit">Save Changes</button>
    </form>
  </div>

  <script src="/ConsultLink/assets/js/student_update_profile.js"></script>
</body>
</html>
