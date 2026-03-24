<?php
require_once __DIR__ . "/../../class/AuthGuard.php";
require_once __DIR__ . "/../../class/AdminDashboardService.php";

AuthGuard::requireAdmin();

$svc = new AdminDashboardService();

$studentId = (int)($_GET["student_id"] ?? 0);

$enrollments = $svc->getStudentEnrollments($studentId);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Student Enrollments</title>

<link rel="stylesheet" href="/ConsultLink/assets/css/admin-dashboard.css">
  <link rel="stylesheet" href="/ConsultLink/assets/css/admin-students.css" />

</head>

<body>

  <div class="wrap">
    <h2>Enrolled Subjects</h2>
    <?php if(empty($enrollments)): ?>
  <div class="empty">No enrolled subjects.</div>
    <?php else: ?>

      <table>
        <thead>
          <tr>
            <th>Subject Code</th>
            <th>Subject Name</th>
            <th>Section</th>
            <th>School Year</th>
            <th>Semester</th>
          </tr>
        </thead>

        <tbody>
          <?php foreach($enrollments as $e): ?>
          <tr>
            <td><?= htmlspecialchars($e["subject_code"]) ?></td>
            <td><?= htmlspecialchars($e["name"]) ?></td>
            <td><?= htmlspecialchars($e["section_name"]) ?></td>
            <td><?= htmlspecialchars($e["school_year_start"]) ?> - <?= htmlspecialchars($e["school_year_start"] + 1) ?></td>
            <td><?= $e["semester"] == 1 ? "1st Sem" : "2nd Sem" ?></td>
          </tr>
          <?php endforeach; ?>

        </tbody>
      </table>
    <?php endif; ?>

  </div>

</body>
</html>