<?php
session_start();
$email = trim((string)($_GET["email"] ?? ""));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="stylesheet" href="/ConsultLink/assets/css/verify_otp.css">
  <title>Verify OTP</title>
</head>

<body>
  <div class="wrap">
    <h1>Verify OTP</h1>
    <p class="muted">Enter the 6-digit code sent to your email.</p>

    <form id="otpForm">
        <label>Email</label>
            <input id="email" type="email" value="<?= htmlspecialchars($email) ?>" required>
        <label>Enter 6-Digit Code</label>

        <div class="pin-container">
            <input type="text" maxlength="1" class="pin-box">
            <input type="text" maxlength="1" class="pin-box">
            <input type="text" maxlength="1" class="pin-box">
            <input type="text" maxlength="1" class="pin-box">
            <input type="text" maxlength="1" class="pin-box">
            <input type="text" maxlength="1" class="pin-box">
        </div>

            <input type="hidden" id="otp" name="otp">

        <button type="submit">Verify</button>
        <div id="msg" class="msg" style="display:none"></div>
    </form>

    <a href="/ConsultLink/pages/login.php">Back to Login</a>
  </div>

<script src="/ConsultLink/assets/js/verify_otp.js"></script>
</body>
</html>