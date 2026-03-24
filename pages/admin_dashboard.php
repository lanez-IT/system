<?php
require_once __DIR__ . "/../class/AuthGuard.php";
require_once __DIR__ . "/../class/AdminDashboardService.php";

AuthGuard::requireAdmin();

$admin = $_SESSION["admin"];
$svc = new AdminDashboardService();

$stats = $svc->getStats();
$departments = $svc->getDepartments();
$subjects    = $svc->getSubjects();
$list        = $svc->listAll();
$sy = (int)($_GET["sy"] ?? (date("n") >= 8 ? date("Y") : date("Y") - 1));
$sem = (int)($_GET["sem"] ?? 1);

$msg = $_GET["msg"] ?? "";
$kind = $_GET["kind"] ?? "ok";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>

  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-dashboard.css" />
</head>
<body>
  <header class="topbar">
    <div>
      <h1>Admin Dashboard</h1>
      <div class="muted">Welcome, <?= htmlspecialchars($admin["full_name"] ?? "Admin") ?></div>
    </div>

    <div class="admin-dd">
      <button id="adminDdBtn" class="btn" type="button">
        Menu ▾
      </button>

      <div id="adminDdMenu" class="admin-dd-menu hidden">
        <button class="admin-dd-item" type="button"
          data-modal data-title="Add Instructor" data-url="/ConsultLink/public/admin/popup_add_instructor.php">
          Add Instructor
        </button>

        <button class="admin-dd-item" type="button"
          data-modal data-title="Add Schedule" data-url="/ConsultLink/public/admin/popup_add_schedule.php">
          Add Schedule
        </button>

        <button class="admin-dd-item" type="button"
          data-modal data-title="Add Department" data-url="/ConsultLink/public/admin/popup_add_department.php">
          Add Department
        </button>

        <button class="admin-dd-item" type="button"
          data-modal data-title="Add Program" data-url="/ConsultLink/public/admin/popup_add_program.php">
          Add Program
        </button>

        <button class="admin-dd-item" type="button"
          data-modal data-title="Add Subject" data-url="/ConsultLink/public/admin/popup_add_subject.php">
          Add Subject
        </button>

        <button class="admin-dd-item" type="button"
          data-modal data-title="Manage Sections" data-url="/ConsultLink/public/admin/popup_manage_sections.php">
          Manage Sections
        </button>

        <a class="admin-dd-item link" href="/ConsultLink/public/admin/admin_students.php">Students</a>

        <div class="admin-dd-sep"></div>

        <a class="admin-dd-item link danger" href="/ConsultLink/handlers/logout.php">Logout</a>
      </div>
    </div>
  </header>

  <main class="wrap">
    
    <?php if ($msg): ?>
      <div class="flash <?= $kind === "err" ? "err" : "ok" ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <section class="grid">
      <div class="card" style="background: #7c3aed">
        <div class="label">Students</div>
        <div class="big"><?= (int)$stats["totalStudents"] ?></div>
        <div class="meta">
          <span>Verified: <?= (int)$stats["verifiedStudents"] ?></span>
          <span>Pending: <b><?= (int)$stats["pendingStudents"] ?></b></span>
        </div>
      </div>

      <div class="card" style="background: #5666f5">
        <div class="label">Instructors</div>
        <div class="big"><?= (int)$stats["totalInstructors"] ?></div>
        <div class="meta"><span>Active teaching accounts</span></div>
      </div>

      <div class="card" style="background: #58a9ff">
        <div class="label">Departments</div>
        <div class="big"><?= (int)$stats["totalDepartments"] ?></div>
        <div class="meta"><span>Total Departments</span></div>
      </div>

      <div class="card" style="background: #4ed6f4">
        <div class="label">Programs</div>
        <div class="big"><?= (int)$stats["totalPrograms"] ?></div>
        <div class="meta"><span>Total Programs</span></div>
      </div>

      <div class="card" style="background: #25bdc5">
        <div class="label">Subjects</div>
        <div class="big"><?= (int)$stats["totalSubjects"] ?></div>
        <div class="meta"><span>Total Subjects</span></div>
      </div>
    </section>

    <section class="card" style="margin-top:18px;">
      <h2>Quick Access</h2>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a class="btn primary" href="/ConsultLink/public/admin/admin_analytics.php?sy=<?= (int)$sy ?>&sem=<?= (int)$sem ?>">Open Booking Analytics</a>
      </div>
    </section>
    <?php $bookingSummary = $svc->getUnifiedBookingSummarySY($sy, $sem); ?>

<section class="card">
  <h2>Instructor Booking Data</h2>

  <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:end;">
    <div>
      <label class="muted" style="display:block; font-weight:700;">School Year</label>
      <select name="sy" class="input">
        <?php for ($y = date("Y"); $y >= date("Y") - 5; $y--): ?>
        <option value="<?= $y ?>" <?= $y == $sy ? "selected" : "" ?>>
          SY <?= $y ?>–<?= $y + 1 ?>
        </option>
        <?php endfor; ?>
      </select>
    </div>

    <div>
      <label class="muted" style="display:block; font-weight:700;">Semester</label>
      <select name="sem" class="input">
        <option value="1" <?= $sem === 1 ? "selected" : "" ?>>1st Sem (August–December)</option>
        <option value="2" <?= $sem === 2 ? "selected" : "" ?>>2nd Sem (January–May)</option>
      </select>
    </div>

    <button class="btn primary" type="submit">Generate</button>
  </form>

  <div style="height:12px;"></div>

  <?php if (empty($bookingSummary)): ?>
    <p class="muted">No data found for this period.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Instructor</th>
            <th>Role</th>
            <th>Total Bookings</th>
            <th>Students</th>
            <th>Total Hours</th>
            <th>Actions</th>
          </tr>
          
        </thead>
        <tbody>
          <?php foreach ($bookingSummary as $r): ?>
            <tr>
              <td><?= htmlspecialchars($r["staff_name"]) ?></td>
              <td>Instructor</td>
              <td><?= (int)$r["total_bookings"] ?></td>
              <td><?= (int)$r["unique_students"] ?></td>
              <td><?= number_format((float)$r["total_hours"], 2) ?></td>
              <td>
                <a class="btn small" href="/ConsultLink/public/admin/admin_instructor_bookings.php?staff_id=<?= (int)$r["staff_id"] ?>&sy=<?= (int)$sy ?>&sem=<?= (int)$sem ?>"style="border: 3px solid #1254b8;">
                  View
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
          
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

    <section class="card">
      <h2>Instructor List</h2>

      <!-- SEARCH BAR ADDED HERE -->
      <div style="margin-bottom: 15px;">
        <input type="text" id="instructorSearch" class="input" placeholder="Search by instructor name..." style="width: 100%; max-width: 300px;">
      </div>

      <?php if (count($list) === 0): ?>
        <p class="muted">No instructors yet.</p>
      <?php else: ?>
        <div class="table-wrap">
          <!-- Added ID to the table -->
          <table id="instructorTable">
            <thead>
              <tr>
                <th>Name</th>
                <th>Role</th>
                <th>Position</th>
                <th>Employee ID</th>
                <th>Email</th>
                <th>Department</th>
                <th>Program</th>
                <th>Subjects</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($list as $i): ?>
                <?php
                  $v = strtolower(trim((string)$i["is_active"]));
                  $active = ($v === "1" || $v === "true" || $v === "active" || $v === "yes");
                  $subText = "-";
                  if (!empty($i["subjects"])) {
                    $parts = [];
                    foreach ($i["subjects"] as $s) $parts[] = $s["subject_code"];
                    $subText = implode(", ", $parts);
                  }
                ?>
                <tr>
                  <td>
                    <?php
                      $nameParts = [];
                      if (!empty($i["first_name"])) $nameParts[] = $i["first_name"];
                      if (!empty($i["middle_name"])) $nameParts[] = $i["middle_name"];
                      if (!empty($i["last_name"])) $nameParts[] = $i["last_name"];
                      $name = trim(implode(" ", $nameParts));
                    ?>
                    <?= htmlspecialchars($name !== "" ? $name : "-") ?>
                  </td>
                  <td>Instructor</td>
                  <td><?= htmlspecialchars($i["position"] ?? "-") ?></td>
                  <td><?= htmlspecialchars($i["employee_id_no"]) ?></td>
                  <td><?= htmlspecialchars($i["email"]) ?></td>
                  <td><?= htmlspecialchars($i["department_name"] ?? "-") ?></td>
                  <td><?= htmlspecialchars($i["program_name"] ?? "-") ?></td>
                  <td><?= htmlspecialchars($subText) ?></td>
                  <td>
                    <span class="badge <?= $active ? "ok" : "off" ?>" >
                      <?= $active ? "Active" : "Inactive" ?>
                    </span>
                  </td>
                  <td class="actions-col">
                    <a class="btn small" href="/ConsultLink/public/admin/admin_edit_instructor.php?id=<?= (int)$i['id'] ?>" style="border: 3px solid #1254b8;">Edit</a>

                    <?php if (($i['staff_role'] ?? 'instructor') === 'instructor'): ?>
                    <button class="btn small" type="button" data-modal data-title="Assign Subject"
                      data-url="/ConsultLink/public/admin/popup_assign_subject_instructor.php?instructor_id=<?= (int)$i['id'] ?>">
                        Assign Subject
                    </button>
                    <?php endif; ?>

                    <form method="POST" action="/ConsultLink/handlers/admin_toggle_instructor.php" class="inline">
                      <input type="hidden" name="id" value="<?= (int)$i['id'] ?>" />
                      <input type="hidden" name="staff_role" value="<?= htmlspecialchars($i['staff_role'] ?? 'instructor') ?>" />
                      <button class="btn small" type="submit" data-confirm="Toggle active status?">
                       Modify
                      </button>
                    </form>

                    <form method="POST" action="/ConsultLink/handlers/admin_delete_instructor.php" class="inline">
                      <input type="hidden" name="id" value="<?= (int)$i['id'] ?>" />
                      <input type="hidden" name="staff_role" value="<?= htmlspecialchars($i['staff_role'] ?? 'instructor') ?>" />
                      <button class="btn small danger" type="submit" data-confirm="Delete this staff account?">
                        Delete
                      </button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
  </main>
<div class="admin-modal" id="adminModal" aria-hidden="true">
  <div class="admin-modal__backdrop" data-close></div>

  <div class="admin-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="adminModalTitle">
    <div class="admin-modal__head">
      <div class="admin-modal__title" id="adminModalTitle">Quick Add</div>

      <div class="admin-modal__headActions">
        <a class="admin-modal__link" id="adminModalOpenFull" href="#" target="_blank" rel="noopener"></a>
        <button class="admin-modal__close" type="button" data-close aria-label="Close">✕</button>
      </div>
    </div>

    <div class="admin-modal__body">
      <iframe class="admin-modal__frame" id="adminModalFrame" src="about:blank"></iframe>
    </div>
  </div>
</div>

<link rel="stylesheet" href="/ConsultLink/assets/css/admin-dashboard-modal.css" />
<script defer src="/ConsultLink/assets/js/admin-dashboard-modal.js"></script>


</body>
</html>