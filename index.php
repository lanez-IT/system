<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>ConsultLink</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    height: 100vh;
    background: url("/Consultlink/images/bg.jpg") no-repeat center center/cover;
    position: relative;
    color: #fff;
}

/* Background overlay */
.overlay {
    position: absolute;
    inset: 0;
    background: rgba(10, 45, 90, 0.75);
    z-index: 1;
}

/* Main container */
.container {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

/* Logo */
.logo-card {
    background: #fff;
    padding: 1px 15px;
    border-radius: 90px;
    margin-bottom: 10px;
}

.logo-card img {
    width: 500px;
}

/* Tagline */
.tagline {
    font-size: 22px;
    margin-bottom: 40px;
}

/* Buttons */
.buttons {
    display: flex;
    gap: 30px;
}

.btn {
    padding: 14px 36px;
    border-radius: 30px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none;
    border: none;
    cursor: pointer;
}

.primary {
    background: #1bb5a9;
    color: #fff;
}

.secondary {
    background: #1f5fbf;
    color: #fff;
}

/* ===== SIGN UP POPUP ===== */
.signup-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.6);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 10;
}

.signup-overlay.active {
    display: flex;
}

.signup-card {
    background: linear-gradient(135deg, #5b5ff0, #6a7cff);
    width: 360px;
    padding: 30px;
    border-radius: 25px;
    text-align: center;
    transform: scale(0.8);
    opacity: 0;
    transition: 0.3s ease;
}

.signup-overlay.active .signup-card {
    transform: scale(1);
    opacity: 1;
}

.signup-logo {
    background: #fff;
    padding: 10px;
    border-radius: 15px;
    margin-bottom: 20px;
}

.signup-logo img {
    width: 180px;
}

.signup-card h2 {
    margin-bottom: 25px;
}

.signup-btn {
    width: 100%;
    padding: 14px;
    border-radius: 30px;
    border: none;
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 15px;
    cursor: pointer;
}

.trust {
    font-size: 14px;
    opacity: 0.9;
    cursor:default;
}

/* Footer */
footer {
    position: absolute;
    bottom: 15px;
    width: 100%;
    text-align: center;
    font-size: 13px;
    opacity: 0.8;
    z-index: 2;
    cursor:default;
}

footer span {
    display: block;
    margin-top: 5px;
    cursor:default;
}
footer span a{
    color: #D5E7F2;
    text-decoration: none;
    cursor: pointer;
}
footer span a:hover{
    color: #27BBF5;
    text-decoration: none;
}
</style>

<body>

<div class="overlay"></div>

<div class="container">

    <div class="logo-card">
        <img src="/ConsultLink/images/logo.png">
    </div>

    <p class="tagline">
        Organizing Instructor–Student Consultations,<br>
        One Schedule at a Time.
    </p>

    <div class="buttons">

        <a href="/ConsultLink/public/student/stu_register.php" class="btn primary">Create Account</a>

        <a href="/ConsultLink/pages/login.php" class="btn secondary">Sign In</a>

    </div>

    <p class="trust">
      🔒 Secure academic consultation system for students and instructors
    </p>

</div>

<div>
     <footer>
        2026 ConsultLink | Negros Oriental State University
    </footer>
</div>

</body>
</html>