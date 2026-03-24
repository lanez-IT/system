<?php
session_start();
if (empty($_SESSION["student"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}

require_once __DIR__ . "/../../class/StudentDashboardService.php";

$student = $_SESSION["student"];
$svc = new StudentDashboardService();
$subjects = $svc->getEnrolledSubjects((int)($student["id"] ?? 0));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ConsultLink | My Enrolled Subjects</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/stu_subjects.css">
</head>
<body>
<div class="wrap">
  <div class="card">
    <div class="top">
      <div>
        <h1>My Enrolled Subjects</h1>
        <p class="muted">View the subjects you are currently enrolled in.</p>
      </div>
      <a class="btn" href="/ConsultLink/pages/stu_dashboard.php">← Back to Dashboard</a>
    </div>

    <?php if (empty($subjects)): ?>
      <div class="empty">No enrolled subjects found.</div>
    <?php else: ?>
      <div class="table-wrap">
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
            <?php foreach ($subjects as $s): ?>
              <tr>
                <td><?= htmlspecialchars($s["subject_code"] ?? "") ?></td>
                <td><?= htmlspecialchars($s["name"] ?? "") ?></td>
                <td><?= htmlspecialchars($s["section_name"] ?? "—") ?></td>
                <td><?= htmlspecialchars(($s["school_year_start"] ?? "") . ' - ' . ((int)($s["school_year_start"] ?? 0) + 1)) ?></td>
                <td><?= (int)($s["semester"] ?? 0) === 1 ? "1st Sem" : "2nd Sem" ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
