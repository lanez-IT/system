<?php
session_start();

require_once __DIR__ . "/../class/Stureg.php";

// Support form POST and JSON POST
$data = $_POST;
if (empty($data)) {
    $raw = file_get_contents("php://input");
    $json = json_decode($raw, true);
    if (is_array($json)) {
        $data = $json;
    }
}

$student = new Student();
$result = $student->registerStudent($data);

if (!empty($result["success"])) {
    $_SESSION["reg_success"] = $result["message"] ?? "Registered successfully. Please verify OTP.";

    // ✅ redirect to OTP page (send email)
    $email = urlencode((string)($data["email"] ?? ""));
    header("Location: /ConsultLink/pages/verify_otp.php?email={$email}");
    exit;
}

$_SESSION["reg_error"] = $result["error"] ?? "Registration failed.";
header("Location: /ConsultLink/pages/stu_register.php");
exit;