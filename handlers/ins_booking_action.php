<?php
session_start();
if (empty($_SESSION["instructor"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}
$ins = $_SESSION["instructor"];

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
  header("Location: /ConsultLink/public/instructor/ins_bookings.php");
  exit;
}

$bookingId = (int)($_POST["booking_id"] ?? 0);
$action = trim($_POST["action"] ?? "");

$map = [
  "approve" => "approved",
  "reject"  => "rejected",
  "cancel"  => "cancelled"
];

if ($bookingId <= 0 || !isset($map[$action])) {
  header("Location: /ConsultLink/public/instructor/ins_bookings.php?msg=Invalid%20request&kind=err");
  exit;
}

require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../class/NotificationService.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require_once __DIR__ . "/../class/InstructorBooking.php";
$svc = new InstructorBooking();

$ok = $svc->updateStatus($bookingId, (int)$ins["id"], $map[$action]);

if ($ok) {

  try {
    $db = new Database();
    $conn = $db->connect();

    $stmt = $conn->prepare("
      SELECT
        b.booking_date, b.start_time, b.end_time, b.status,
        s.id AS student_id,
        s.email AS student_email,
        s.first_name AS student_first_name,
        COALESCE(i.first_name,'') AS instructor_first_name,
        COALESCE(i.last_name,'')  AS instructor_last_name
      FROM bookings b
      JOIN students s ON s.id = b.student_id
      JOIN instructors i ON i.id = b.instructor_id
      WHERE b.id = ? AND b.instructor_id = ?
      LIMIT 1
    ");
    $insId = (int)$ins["id"];
    $stmt->bind_param("ii", $bookingId, $insId);
    $stmt->execute();
    $info = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($info && !empty($info["student_email"])) {
      $studentName = trim(($info["student_first_name"] ?? "Student"));
      $insName = trim(($info["instructor_first_name"] ?? "") . " " . ($info["instructor_last_name"] ?? ""));
      $status = strtolower((string)($info["status"] ?? ""));

      $title = "Booking update";
      if ($status === "approved") $title = "Your booking was approved ✅";
      else if ($status === "rejected") $title = "Your booking was rejected ❌";
      else if ($status === "cancelled") $title = "Your booking was cancelled 🚫";

      $date = htmlspecialchars((string)($info["booking_date"] ?? ""), ENT_QUOTES, "UTF-8");
      $time = htmlspecialchars((string)($info["start_time"] ?? "") . " - " . (string)($info["end_time"] ?? ""), ENT_QUOTES, "UTF-8");
      $studentNameEsc = htmlspecialchars($studentName, ENT_QUOTES, "UTF-8");
      $insNameEsc = htmlspecialchars($insName !== "" ? $insName : "Instructor", ENT_QUOTES, "UTF-8");
      $statusEsc = htmlspecialchars(strtoupper($status), ENT_QUOTES, "UTF-8");

      $subject = "ConsultLink: " . $title;

      $html = "
        <div style='font-family:system-ui,Arial,sans-serif;line-height:1.5'>
          <h2 style='margin:0 0 10px'>{$title}</h2>
          <p>Hello <b>{$studentNameEsc}</b>,</p>
          <p>Your consultation booking with <b>{$insNameEsc}</b> has been updated to: <b>{$statusEsc}</b>.</p>
          <p style='margin:12px 0 0'><b>Date:</b> {$date}<br><b>Time:</b> {$time}</p>
          <p style='margin-top:14px;color:#6b7280'>This is an automated message from ConsultLink.</p>
        </div>
      ";

      try {
  $googlePassword = "ggwtvmcgqeoyeajn";
  $mail = new PHPMailer(true);

  $mail->isSMTP();
  $mail->Host       = "smtp.gmail.com";
  $mail->SMTPAuth   = true;
  $mail->Username   = "groupfifteen401@gmail.com";
  $mail->Password   = $googlePassword;
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
  $mail->Port       = 465;

  $mail->setFrom("groupfifteen401@gmail.com", "ConsultLink");
  $mail->addAddress((string)$info["student_email"]);

  $mail->isHTML(true);
  $mail->Subject = $subject;
  $mail->Body    = $html;

  $mail->send();
} catch (Throwable $e) {

}

      try {
        $notif = new NotificationService($conn);
        $notif->create(
          'student',
          (int)($info['student_id'] ?? 0),
          'Instructor booking ' . ucfirst($status),
          'Your consultation with ' . ($insName !== '' ? $insName : 'your instructor') . ' is now ' . strtoupper($status) . ' for ' . (($info['booking_date'] ?? '') . ' ' . ($info['start_time'] ?? '') . '-' . ($info['end_time'] ?? '')) . '.',
          '/ConsultLink/public/student/stu_my_bookings.php'
        );
      } catch (Throwable $e) {}
    }
  } catch (Throwable $e) {

  }

  header("Location: /ConsultLink/public/instructor/ins_bookings.php?status=pending&msg=Updated%20successfully&kind=ok");
  exit;
}

header("Location: /ConsultLink/public/instructor/ins_bookings.php?msg=Update%20failed%20or%20not%20allowed&kind=err");
exit;
