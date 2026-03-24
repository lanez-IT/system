<?php
declare(strict_types=1);

session_start();
if (empty($_SESSION["instructor"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}

require_once __DIR__ . "/../config.php";

$db = new Database();
$conn = $db->connect();

$insId = (int)($_SESSION["instructor"]["id"] ?? 0);

$first  = trim((string)($_POST["first_name"] ?? ""));
$middle = trim((string)($_POST["middle_name"] ?? ""));
$last   = trim((string)($_POST["last_name"] ?? ""));
$position = trim((string)($_POST["position"] ?? ""));
$departmentId = (int)($_POST["department_id"] ?? 0);

if ($insId <= 0 || $first === "" || $last === "" || $position === "" || $departmentId <= 0) {
  header("Location: /ConsultLink/public/instructor/ins_profile_edit.php?msg=" . urlencode("Please fill all required fields.") . "&kind=err");
  exit;
}

/* ---- avatar upload (optional) ---- */
$avatarUrl = null;

if (!empty($_FILES["avatar"]) && ($_FILES["avatar"]["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
  if (($_FILES["avatar"]["error"] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
    header("Location: /ConsultLink/public/instructor/ins_profile_edit.php?msg=" . urlencode("Upload failed.") . "&kind=err");
    exit;
  }

  $maxBytes = 2 * 1024 * 1024; // 2MB
  if (($_FILES["avatar"]["size"] ?? 0) > $maxBytes) {
    header("Location: /ConsultLink/public/instructor/ins_profile_edit.php?msg=" . urlencode("Image too large (max 2MB).") . "&kind=err");
    exit;
  }

  $tmp = $_FILES["avatar"]["tmp_name"];
  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime = $finfo->file($tmp);

  $extMap = ["image/jpeg"=>"jpg","image/png"=>"png","image/webp"=>"webp"];
  if (!isset($extMap[$mime])) {
    header("Location: /ConsultLink/public/instructor/ins_profile_edit.php?msg=" . urlencode("Invalid image type.") . "&kind=err");
    exit;
  }

  $dirFs = __DIR__ . "/../uploads/instructors";
  if (!is_dir($dirFs)) mkdir($dirFs, 0777, true);

  $filename = $insId . "_" . time() . "." . $extMap[$mime];
  $destFs = $dirFs . "/" . $filename;

  if (!move_uploaded_file($tmp, $destFs)) {
    header("Location: /ConsultLink/public/instructor/ins_profile_edit.php?msg=" . urlencode("Could not save image.") . "&kind=err");
    exit;
  }

  $avatarUrl = "/ConsultLink/uploads/instructors/" . $filename;
}

/* ---- update db ---- */
if ($avatarUrl !== null) {
  $stmt = $conn->prepare("
    UPDATE instructors
    SET first_name=?, middle_name=?, last_name=?, position=?, department_id=?, avatar_url=?
    WHERE id=?
    LIMIT 1
  ");
  $stmt->bind_param("ssssisi", $first, $middle, $last, $position, $departmentId, $avatarUrl, $insId);
} else {
  $stmt = $conn->prepare("
    UPDATE instructors
    SET first_name=?, middle_name=?, last_name=?, position=?, department_id=?
    WHERE id=?
    LIMIT 1
  ");
  $stmt->bind_param("ssssii", $first, $middle, $last, $position, $departmentId, $insId);
}

$ok = $stmt->execute();
$err = $stmt->error;
$stmt->close();

if (!$ok) {
  header("Location: /ConsultLink/public/instructor/ins_profile_edit.php?msg=" . urlencode($err ?: "Update failed.") . "&kind=err");
  exit;
}

/* ---- refresh session ---- */
$stmt2 = $conn->prepare("SELECT * FROM instructors WHERE id=? LIMIT 1");
$stmt2->bind_param("i", $insId);
$stmt2->execute();
$updated = $stmt2->get_result()->fetch_assoc();
$stmt2->close();

if ($updated) $_SESSION["instructor"] = $updated;

header("Location: /ConsultLink/public/instructor/ins_profile.php?msg=" . urlencode("Profile updated ✅") . "&kind=ok");
exit;