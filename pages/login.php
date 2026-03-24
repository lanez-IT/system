<?php
session_start();

$err = $_SESSION["login_error"] ?? "";
unset($_SESSION["login_error"]);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>ConsultLink | Sign In</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/login.css">
</head>
<body>
  <div class="card">
    <div class="logo">ConsultLink</div>
    <h3>Sign In</h3>

    <div id="alert" class="alert" style="display:none;"></div>

    <?php if ($err): ?>
      <div class="alert error" style="display:block;"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>


<form id="loginForm">
  <label for="identifier">Email or Student ID</label>
  <input id="identifier" type="text" name="identifier" required>

  <label for="pw">Password</label>
  <div class="pw-wrap">
    <input id="pw" type="password" name="password" required>
  </div>

  <button id="btn" type="submit">Sign In</button>
    <div class="footer">
    Don't have an account?
    <a href="/ConsultLink/public/student/stu_register.php">Register</a>
  </div>

</form>

  </div>

  
</body>
<script src="/ConsultLink/assets/js/login.js"></script>
</html>
