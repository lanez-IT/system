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

$me = cl_get_student_profile($conn, $studentId);
if (!$me) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}

$name = trim(implode(" ", array_filter([
  $me["first_name"] ?? "",
  $me["middle_name"] ?? "",
  $me["last_name"] ?? ""
])));

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ConsultLink | My Profile</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/student_profile.css">
</head>
<body>
  <div class="wrap">
    <div class="top">
      <h1 style="margin:0;">My Profile</h1>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a class="btn" href="/ConsultLink/pages/stu_dashboard.php">← Dashboard</a>
        <a class="btn primary" href="/ConsultLink/public/student/stu_update_profile.php">Edit Profile</a>
      </div>
    </div>

    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card">
      <div class="head">
        <img class="avatar" src="<?= htmlspecialchars($me["avatar_url"] ?: "/ConsultLink/assets/img/default_avatar.png") ?>" alt="Avatar">
        <div>
          <p class="name"><?= htmlspecialchars($name ?: "Student") ?></p>
          <div class="muted"><?= htmlspecialchars($me["email"] ?? "") ?></div>
        </div>
      </div>

      <div class="grid">
        <div class="field">
          <div class="label">Student ID</div>
          <div class="value"><?= htmlspecialchars($me["student_id_no"] ?? "") ?></div>
        </div>

        <div class="field">
          <div class="label">Department</div>
          <div class="value"><?= htmlspecialchars($me["department_name"] ?: "—") ?></div>
        </div>

        <div class="field">
          <div class="label">Program</div>
          <div class="value"><?= htmlspecialchars($me["program_name"] ?: "—") ?></div>
        </div>

        <div class="field">
          <div class="label">Status</div>
          <div class="value"><?= !empty($me["is_verified"]) ? "Verified ✅" : "Not Verified" ?></div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
