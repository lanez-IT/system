<?php

session_start();
if (empty($_SESSION["student"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}

require_once __DIR__ . "/../config.php";

$db = new Database();
$conn = $db->connect();

$studentId = (int)($_SESSION["student"]["id"] ?? 0);

$first  = trim((string)($_POST["first_name"] ?? ""));
$middle = trim((string)($_POST["middle_name"] ?? ""));
$last   = trim((string)($_POST["last_name"] ?? ""));
$sidno  = trim((string)($_POST["student_id_no"] ?? ""));
$dept   = trim((string)($_POST["department"] ?? ""));
$prog   = trim((string)($_POST["program"] ?? ""));

if ($studentId <= 0 || $first === "" || $last === "" || $sidno === "") {
  header("Location: /ConsultLink/public/student/stu_profile.php?msg=" . urlencode("Missing required fields.") . "&kind=err");
  exit;
}

// --- avatar upload (optional) ---
$avatarUrl = null;

if (!empty($_FILES["avatar"]) && ($_FILES["avatar"]["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {

  if (($_FILES["avatar"]["error"] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
    header("Location: /ConsultLink/public/student/stu_profile.php?msg=" . urlencode("Upload failed.") . "&kind=err");
    exit;
  }

  $maxBytes = 2 * 1024 * 1024; // 2MB
  if (($_FILES["avatar"]["size"] ?? 0) > $maxBytes) {
    header("Location: /ConsultLink/public/student/stu_profile.php?msg=" . urlencode("Image too large (max 2MB).") . "&kind=err");
    exit;
  }

  $tmp = $_FILES["avatar"]["tmp_name"];
  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime = $finfo->file($tmp);

  $extMap = [
    "image/jpeg" => "jpg",
    "image/png"  => "png",
    "image/webp" => "webp",
  ];

  if (!isset($extMap[$mime])) {
    header("Location: /ConsultLink/public/student/stu_profile.php?msg=" . urlencode("Invalid image type.") . "&kind=err");
    exit;
  }

  $ext = $extMap[$mime];

  $dirFs = __DIR__ . "/../uploads/students";
  if (!is_dir($dirFs)) mkdir($dirFs, 0777, true);

  $filename = $studentId . "_" . time() . "." . $ext;
  $destFs = $dirFs . "/" . $filename;

  if (!move_uploaded_file($tmp, $destFs)) {
    header("Location: /ConsultLink/public/student/stu_profile.php?msg=" . urlencode("Could not save image.") . "&kind=err");
    exit;
  }

  $avatarUrl = "/ConsultLink/uploads/students/" . $filename;
}

// Update DB
if ($avatarUrl !== null) {
  $stmt = $conn->prepare("
    UPDATE students
    SET first_name=?, middle_name=?, last_name=?, student_id_no=?, department=?, program=?, avatar_url=?
    WHERE id=?
    LIMIT 1
  ");
  $stmt->bind_param("sssssssi", $first, $middle, $last, $sidno, $dept, $prog, $avatarUrl, $studentId);
} else {
  $stmt = $conn->prepare("
    UPDATE students
    SET first_name=?, middle_name=?, last_name=?, student_id_no=?, department=?, program=?
    WHERE id=?
    LIMIT 1
  ");
  $stmt->bind_param("ssssssi", $first, $middle, $last, $sidno, $dept, $prog, $studentId);
}

$ok = $stmt->execute();
$err = $stmt->error;
$stmt->close();

if (!$ok) {
  header("Location: /ConsultLink/public/student/stu_profile.php?msg=" . urlencode($err ?: "Update failed.") . "&kind=err");
  exit;
}

// Refresh session with latest data
$stmt2 = $conn->prepare("SELECT * FROM students WHERE id=? LIMIT 1");
$stmt2->bind_param("i", $studentId);
$stmt2->execute();
$updated = $stmt2->get_result()->fetch_assoc();
$stmt2->close();

if ($updated) $_SESSION["student"] = $updated;

header("Location: /ConsultLink/public/student/stu_profile.php?msg=" . urlencode("Profile updated ✅") . "&kind=ok");
exit;