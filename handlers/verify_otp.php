<?php
declare(strict_types=1);

session_start();
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config.php";

$data = $_POST;
if (empty($data)) {
  $raw = file_get_contents("php://input");
  $json = json_decode($raw, true);
  if (is_array($json)) $data = $json;
}

$email = strtolower(trim((string)($data["email"] ?? "")));
$otp   = trim((string)($data["otp"] ?? ""));

if ($email === "" || $otp === "") {
  echo json_encode(["success" => false, "error" => "Email and OTP are required."]);
  exit;
}

if (!preg_match('/^\d{6}$/', $otp)) {
  echo json_encode(["success" => false, "error" => "OTP must be 6 digits."]);
  exit;
}

$db = new Database();
$conn = $db->connect();

// check match
$stmt = $conn->prepare("SELECT id, otp FROM students WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
  echo json_encode(["success" => false, "error" => "Account not found."]);
  exit;
}

if ((string)$row["otp"] !== $otp) {
  echo json_encode(["success" => false, "error" => "Invalid OTP."]);
  exit;
}

// mark verified + clear otp
$stmt2 = $conn->prepare("UPDATE students SET is_verified = 1, otp = NULL WHERE id = ? LIMIT 1");
$id = (int)$row["id"];
$stmt2->bind_param("i", $id);
$ok = $stmt2->execute();
$stmt2->close();

if (!$ok) {
  echo json_encode(["success" => false, "error" => "Failed to verify OTP."]);
  exit;
}

echo json_encode(["success" => true, "message" => "OTP verified ✅ You can now login."]);