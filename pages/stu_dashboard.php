<?php
session_start();
if (empty($_SESSION["student"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}
$user = $_SESSION["student"];

require_once __DIR__ . "/../class/StudentDashboardService.php";
$svc = new StudentDashboardService();
$hasNotif = $svc->hasNotifications((int)$user["id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ConsultLink | Student Dashboard</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/stu_dashboard.css">
</head>
<body>

<header class="topbar">

    <div class="logo"><img src="/ConsultLink/images/1.png"></div>


  <div class="search-wrap">
    <span class="search-icon">🔎</span>
    <input id="searchInput" type="text" placeholder="Search for an instructor..." autocomplete="off" />
  </div>

  <div class="top-actions">
    <a class="icon-btn" href="/ConsultLink/public/student/stu_book_consultation.php" title="Book Consultation">➕</a>
    <a class="icon-btn" href="/ConsultLink/public/student/stu_my_bookings.php" title="My Bookings">📅</a>

    <div class="notif-wrap">
      <button id="notifBtn" class="icon-btn notif-trigger" aria-label="Notifications" type="button">
        🔔
        <span id="notifDot" class="notif-dot <?= $hasNotif ? '' : 'hidden' ?>"></span>
      </button>
    </div>

    <div class="profile">
      <button id="profileBtn" class="profile-btn" type="button">
        <?php
        $avatar = !empty($user["avatar_url"])
          ? $user["avatar_url"]
          : null;
        ?>

        <?php if ($avatar): ?>
          <img class="avatar-sm" src="<?= htmlspecialchars($avatar) ?>" alt="Avatar">
        <?php else: ?>
      <span class="avatar-sm letter">
        <?= htmlspecialchars(mb_substr($user["first_name"] ?? "U", 0, 1)) ?>
      </span>
        <?php endif; ?>
        <span class="profile-name"><?= htmlspecialchars(trim(($user["last_name"] ?? "") . ", " .($user["first_name"] ?? "") . " " .($user["middle_name"] ?? ""))) ?: "Student" ?></span>
        <span class="chev">▾</span>
      </button>

      <div id="profileMenu" class="dropdown hidden">
        <a href="/ConsultLink/public/student/stu_profile.php">My Profile</a>
        <a href="/ConsultLink/public/student/stu_subjects.php">My Subjects</a>
        <a href="/ConsultLink/public/student/stu_settings.php">Settings</a>
        <hr />
        <a href="/ConsultLink/handlers/logout.php">Log Out</a>
      </div>
    </div>
  </div>

  <div id="notifMenu" class="dropdown notif hidden">
    <div class="dropdown-title">Notifications</div>
    <div id="notifList" class="notif-list">
      <div class="notif-empty">No notifications yet.</div>
    </div>
  </div>

</header>

<main class="container">
  <div class="hero">
    <h1>Welcome to your Dashboard!</h1>
    <p>Find and connect with your instructors.</p>
  </div>

  <section>
    <div class="section-head">
      <h2>Instructors</h2>
      <div class="hint">Tip: search by name, department, or position.</div>
    </div>

    <div id="cards" class="grid"></div>

    <div id="emptyState" class="empty hidden">
      No instructors found. Try another search.
    </div>
  </section>
</main>

<div id="modalBackdrop" class="backdrop hidden"></div>
  <div id="scheduleModal" class="modal hidden" role="dialog" aria-modal="true">
    <div class="modal-head">
      <div>
        <div id="modalName" class="modal-title">Instructor Schedule</div>
        <div id="modalDept" class="modal-subtitle"></div>
      </div>
      <button id="modalClose" class="icon-btn" aria-label="Close">✕</button>
    </div>

    <div id="scheduleBody" class="modal-body"></div>
  </div>
</div>


<script src="/ConsultLink/assets/js/stu_dashboard.js"></script>

</body>
</html>
