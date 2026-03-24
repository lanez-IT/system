<?php
require_once __DIR__ . "/../../config.php";

$db = new Database();
$conn = $db->connect();
$departments = $conn->query("SELECT id, name FROM departments ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>ConsultLink | Create Account</title>

  <link rel="stylesheet" href="/ConsultLink/assets/css/stu-register.css">
  <script defer src="/ConsultLink/assets/js/stu-register.js"></script>
</head>
<body>

<div class="card">
  <div class="logo">ConsultLink</div>
  <div class="subtitle">Instructor–Student Consultation Scheduling System</div>

  <h3>Create Account</h3>

  <form id="stuRegForm" action="/ConsultLink/handlers/stu-reg.php" method="POST">
    <label for="first_name">First Name</label>
    <input type="text" id="first_name" name="first_name" placeholder="First Name" autocomplete="given-name" required>

    <label for="middle_name">Middle Name (optional)</label>
    <input type="text" id="middle_name" name="middle_name" placeholder="Middle Name" autocomplete="additional-name">

    <label for="last_name">Last Name</label>
    <input type="text" id="last_name" name="last_name" placeholder="Last Name" autocomplete="family-name" required>

    <label for="student_id_no">Student ID No.</label>
    <input type="text" id="student_id_no" name="student_id_no" placeholder="Student ID No." autocomplete="username" required>

    <label for="department_id">Department</label>
    <select id="department_id" name="department_id" required autocomplete="organization">
      <option value="">Choose Department</option>
      <?php while ($d = $departments->fetch_assoc()): ?>
        <option value="<?= (int)$d["id"] ?>"><?= htmlspecialchars($d["name"]) ?></option>
      <?php endwhile; ?>
    </select>

    <label for="program_id">Program</label>
    <select id="program_id" name="program_id" required autocomplete="organization-title">
      <option value="">Choose Program</option>
    </select>

    <label for="email">Email Address</label>
    <input type="email" id="email" name="email" placeholder="Email Address" autocomplete="email" required>

    <button type="button" onclick="openPasswordModal()">Create Account</button>
    <input type="hidden" name="password" id="hiddenPassword">
  </form>

  <div class="footer">
    Already have an account?
    <a href="/ConsultLink/pages/login.php">Sign In</a>
  </div>
</div>

<!-- Password Modal -->
<div id="passwordModal" class="modal-overlay">
  <div class="modal">
    <h3 style="margin-top:0; text-align:center;">Set Your Password</h3>

    <label for="password">Password</label>
    <input type="password" id="password" placeholder="Enter password" autocomplete="new-password" required>

    <label for="confirmPassword">Confirm Password</label>
    <input type="password" id="confirmPassword" placeholder="Confirm password" autocomplete="new-password" required>

    <p id="passwordError" class="err">Passwords do not match</p>

    <button type="button" onclick="submitWithPassword()">Confirm</button>
  </div>
</div>

</body>
</html>
