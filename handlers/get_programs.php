<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config.php";

$deptId = (int)($_GET["department_id"] ?? 0);
if ($deptId <= 0) {
  echo json_encode(["success" => false, "error" => "Invalid department_id"]);
  exit;
}

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("SELECT id, name FROM programs WHERE department_id = ? ORDER BY name ASC");
$stmt->bind_param("i", $deptId);
$stmt->execute();
$res = $stmt->get_result();

$rows = [];
while ($r = $res->fetch_assoc()) $rows[] = $r;

$stmt->close();

echo json_encode(["success" => true, "programs" => $rows]);