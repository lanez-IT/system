<?php
session_start();
if (empty($_SESSION["instructor"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}

require_once __DIR__ . "/../../config.php";
require_once __DIR__ . "/../../class/instructor_profile_queries.php";

$db = new Database();
$conn = $db->connect();

$insId = (int)($_SESSION["instructor"]["id"] ?? 0);
$me = cl_get_instructor_profile($conn, $insId);

if (!$me) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}

$name = trim(implode(" ", array_filter([
  $me["first_name"] ?? null,
  $me["middle_name"] ?? null,
  $me["last_name"] ?? null,
])));

$msg  = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";

$avatar = $me["avatar_url"] ?: "/ConsultLink/assets/img/default_avatar.png";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ConsultLink | Instructor Profile</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/instructor_profile.css">
</head>
<body>
  <div class="wrap">
    <div class="top">
      <h1 style="margin:0;">My Profile</h1>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a class="btn" href="/ConsultLink/pages/ins_dashboard.php">← Dashboard</a>
        <a class="btn primary" href="/ConsultLink/public/instructor/ins_profile_edit.php">Edit Profile</a>
      </div>
    </div>

    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="card">
      <div class="head">
        <img class="avatar" src="<?= htmlspecialchars($avatar) ?>" alt="Avatar">
        <div>
          <p class="name"><?= htmlspecialchars($name ?: "Instructor") ?></p>
          <div class="muted"><?= htmlspecialchars($me["email"] ?? "") ?></div>
          <div class="muted"><?= htmlspecialchars($me["department_name"] ?: "—") ?></div>
        </div>
      </div>

      <div class="grid">
        <div class="field">
          <div class="label">Employee ID No.</div>
          <div class="value"><?= htmlspecialchars($me["employee_id_no"] ?? "") ?></div>
        </div>

        <div class="field">
          <div class="label">Position</div>
          <div class="value"><?= htmlspecialchars($me["position"] ?? "—") ?></div>
        </div>

        <div class="field">
          <div class="label">Status</div>
          <div class="value"><?= !empty($me["is_active"]) ? "Verified ✅" : "Not Verified" ?></div>
        </div>

        <div class="field">
          <div class="label">Joined</div>
          <div class="value"><?= htmlspecialchars($me["created_at"] ?? "") ?></div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
