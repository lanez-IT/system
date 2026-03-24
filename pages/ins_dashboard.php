<?php
session_start();
if (empty($_SESSION["instructor"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}

$ins = $_SESSION["instructor"];

require_once __DIR__ . "/../class/InstructorBooking.php";
require_once __DIR__ . "/../class/NotificationService.php";
$booking = new InstructorBooking();
$counts = $booking->counts((int)$ins["id"]);
$notifSvc = new NotificationService();
$unreadNotif = $notifSvc->unreadCount('instructor', (int)$ins['id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ConsultLink | Instructor Dashboard</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/ins_dashboard.css">
</head>
<body>

<header class="topbar">

    <div class="logo"><img src="/ConsultLink/images/1.png"></div>

  <div class="top-actions">

    <div class="notif-wrap">
      <button id="notifBtn" class="profile-btn notif-trigger" type="button" aria-label="Notifications">
        <span>🔔</span>
        <span id="notifDot" class="notif-dot <?= $unreadNotif > 0 ? '' : 'hidden' ?>"></span>
      </button>
      <div class="menu notif-menu" id="notifMenu">
        <div class="menu-title">Notifications</div>
        <div id="notifList" class="notif-list"><div class="notif-empty">No notifications yet.</div></div>
      </div>
    </div>

    <div class="dropdown">
      <button class="profile-btn" id="profileBtn" type="button">

        <?php
        $avatar = !empty($ins["avatar_url"])
          ? $ins["avatar_url"]
          : "/ConsultLink/assets/img/default_avatar.png";
        ?>

        <img src="<?= htmlspecialchars($avatar) ?>" class="avatar-img" alt="Instructor Avatar">

        <span class="profile-name">
          <?= htmlspecialchars(
            ($ins["first_name"] ?? "") . " " .
            ($ins["middle_name"] ?? "") . " " .
            ($ins["last_name"] ?? "")
          ) ?>
        </span>

      <span class="caret">▾</span>
      </button>

      <div class="menu" id="profileMenu">
        <a href="/ConsultLink/public/instructor/ins_profile.php">My Profile</a>
        <a href="/ConsultLink/public/instructor/ins_subjects.php">My Subjects</a>
        <a href="/ConsultLink/public/instructor/ins_settings.php">Settings</a>
        <div class="divider"></div>
        <a href="/ConsultLink/handlers/logout.php">Log out</a>
      </div>
    </div>
  </div>
</header>

<main class="container">
  <div class="hero">
    <div>
      <h1>Welcome, <?= htmlspecialchars(($ins["first_name"] ?? "") . " " .
          ($ins["middle_name"] ?? "") . " " .
          ($ins["last_name"] ?? "")) ?></h1>
      <p>Manage your schedule and review student booking requests.</p>
    </div>
    <div class="chips">
      <span class="chip"><?= htmlspecialchars($ins["position"] ?? "") ?></span>
    </div>
  </div>

  <div class="stats">
    <div class="stat">
      <div class="stat-title">Pending</div>
      <div class="stat-num"><?= (int)$counts["pending"] ?></div>
    </div>
    <div class="stat">
      <div class="stat-title">Approved</div>
      <div class="stat-num"><?= (int)$counts["approved"] ?></div>
    </div>
    <div class="stat">
      <div class="stat-title">Rejected</div>
      <div class="stat-num"><?= (int)$counts["rejected"] ?></div>
    </div>
    <div class="stat">
      <div class="stat-title">Cancelled</div>
      <div class="stat-num"><?= (int)$counts["cancelled"] ?></div>
    </div>
  </div>

  <div class="cards">
    <a class="card" href="/ConsultLink/public/instructor/ins_bookings.php">
      <div class="card-title">View Student Bookings</div>
      <div class="card-text">Approve or reject booking requests.</div>
      <div class="card-cta">Open →</div>
    </a>

    <a class="card" href="/ConsultLink/public/instructor/instructor_schedule.php">
      <div class="card-title">My Schedule</div>
      <div class="card-text">Update your available slots.</div>
      <div class="card-cta">Open →</div>
    </a>
  </div>
</main>

<script src="/ConsultLink/assets/js/ins_dashboard.js"></script>
</body>
</html>
