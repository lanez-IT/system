<?php
declare(strict_types=1);

session_start();
header("Content-Type: application/json; charset=UTF-8");

if (empty($_SESSION["student"])) {
  http_response_code(401);
  echo json_encode(["success" => false, "error" => "Unauthorized"]);
  exit;
}

require_once __DIR__ . "/../class/BookingService.php";
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;

$studentId = (int)($_SESSION["student"]["id"] ?? 0);

// Accept JSON or normal form POST
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);
if (!is_array($data)) $data = $_POST;

$instructorId = (int)($data["instructor_id"] ?? 0);
$subjectId    = (int)($data["subject_id"] ?? 0);
$bookingDate  = trim((string)($data["booking_date"] ?? ""));
$startTime    = trim((string)($data["start_time"] ?? ""));
$endTime      = trim((string)($data["end_time"] ?? ""));
$sectionId = isset($data["section_id"]) && $data["section_id"] !== "" ? (int)$data["section_id"] : null;
$note         = trim((string)($data["note"] ?? ""));


if ($studentId <= 0) {
  echo json_encode(["success" => false, "error" => "Invalid student session."]);
  exit;
}

if ($instructorId <= 0 || $subjectId <= 0 || $bookingDate === "" || $startTime === "" || $endTime === "") {
  echo json_encode(["success" => false, "error" => "Missing required fields."]);
  exit;
}

// Simple date format validation (YYYY-MM-DD)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $bookingDate)) {
  echo json_encode(["success" => false, "error" => "Invalid booking_date format."]);
  exit;
}

// Simple time format validation (HH:MM or HH:MM:SS)
if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $startTime) || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $endTime)) {
  echo json_encode(["success" => false, "error" => "Invalid time format."]);
  exit;
}

// Normalize to HH:MM:SS
if (strlen($startTime) === 5) $startTime .= ":00";
if (strlen($endTime) === 5) $endTime .= ":00";

$svc = new BookingService();
$result = $svc->createBooking(
  $studentId,
  $instructorId,
  $subjectId,
  $bookingDate,
  $startTime,
  $endTime,
  $note,
  $sectionId
);
// Notify instructor via email (best-effort; won't affect booking response)
if (!empty($result["success"])) {
  try {
    // 1) Find the newly created booking row (works even if createBooking doesn't return booking_id)
    $db = new Database();
    $conn = $db->connect();

    $stmt = $conn->prepare("
      SELECT
        b.id,
        b.booking_date, b.start_time, b.end_time, b.status,
        i.email AS instructor_email,
        COALESCE(i.first_name,'') AS instructor_first_name,
        COALESCE(i.last_name,'')  AS instructor_last_name,
        COALESCE(s.first_name,'') AS student_first_name,
        COALESCE(s.last_name,'')  AS student_last_name,
        s.email AS student_email,
        subj.subject_code
      FROM bookings b
      JOIN instructors i ON i.id = b.instructor_id
      JOIN students s ON s.id = b.student_id
      LEFT JOIN subjects subj ON subj.id = b.subject_id
      WHERE b.student_id = ?
        AND b.instructor_id = ?
        AND b.subject_id = ?
        AND b.booking_date = ?
        AND b.start_time = ?
        AND b.end_time = ?
      ORDER BY b.id DESC
      LIMIT 1
    ");
    $stmt->bind_param("iiisss", $studentId, $instructorId, $subjectId, $bookingDate, $startTime, $endTime);
    $stmt->execute();
    $info = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($info && !empty($info["instructor_email"])) {
      // 2) Build email
      $instructorName = trim(($info["instructor_first_name"] ?? "") . " " . ($info["instructor_last_name"] ?? ""));
      if ($instructorName === "") $instructorName = "Instructor";

      $studentName = trim(($info["student_first_name"] ?? "") . " " . ($info["student_last_name"] ?? ""));
      if ($studentName === "") $studentName = "Student";

      $subjectCode = $info["subject_code"] ?? "-";
      $date = $info["booking_date"] ?? "";
      $time = ($info["start_time"] ?? "") . " - " . ($info["end_time"] ?? "");
      $studentEmail = $info["student_email"] ?? "-";

      $mailSubject = "ConsultLink: New Booking Request";

      $html = "
        <div style='font-family:system-ui,Arial,sans-serif;line-height:1.5'>
          <h2 style='margin:0 0 10px'>New booking request 📅</h2>
          <p>Hello <b>" . htmlspecialchars($instructorName) . "</b>,</p>
          <p>You have a new consultation booking request.</p>
          <p style='margin:12px 0 0'>
            <b>Student:</b> " . htmlspecialchars($studentName) . "<br>
            <b>Student Email:</b> " . htmlspecialchars($studentEmail) . "<br>
            <b>Subject:</b> " . htmlspecialchars($subjectCode) . "<br>
            <b>Date:</b> " . htmlspecialchars($date) . "<br>
            <b>Time:</b> " . htmlspecialchars($time) . "
          </p>
          <p style='margin-top:14px;color:#6b7280'>
            Please log in to ConsultLink to approve/reject the booking.
          </p>
        </div>
      ";

      // 3) Send via PHPMailer SMTP (same as OTP)
      $googlePassword = "ggwtvmcgqeoyeajn"; // ⚠️ better: move to config file later

      $mail = new PHPMailer(true);
      $mail->isSMTP();
      $mail->Host       = "smtp.gmail.com";
      $mail->SMTPAuth   = true;
      $mail->Username   = "groupfifteen401@gmail.com";
      $mail->Password   = $googlePassword;
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
      $mail->Port       = 465;

      $mail->setFrom("groupfifteen401@gmail.com", "ConsultLink");
      $mail->addAddress((string)$info["instructor_email"]);

      $mail->isHTML(true);
      $mail->Subject = $mailSubject;
      $mail->Body    = $html;

      $mail->send();
    }
  } catch (Throwable $e) {
    // ignore mail failures so booking still succeeds
  }
}

echo json_encode($result);