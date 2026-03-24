<?php
header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/../config.php";

$db = new Database();
$conn = $db->connect();

$q = trim($_GET["q"] ?? "");

$sql = "
  SELECT
  i.id,
  CONCAT_WS(' ',
    i.first_name,
    NULLIF(i.middle_name,''),
    i.last_name
  ) AS name_only,
  i.position,
  COALESCE(d.name, '') AS department,
  i.avatar_url
FROM instructors i
LEFT JOIN departments d ON d.id = i.department_id
WHERE i.is_active = 1
";

$params = [];
$types = "";

if ($q !== "") {
  $sql .= " AND (
      i.first_name LIKE ? OR
      i.middle_name LIKE ? OR
      i.last_name LIKE ? OR
      i.position LIKE ? OR
      d.name LIKE ?
  )";
  $like = "%$q%";
  $params = [$like, $like, $like, $like, $like];
  $types = "sssss";
}

$sql .= " ORDER BY i.last_name ASC, i.first_name ASC";

$stmt = $conn->prepare($sql);

if ($params) {
  $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $row["full_name"] = $row["name_only"] .
        ($row["position"] ? " (" . $row["position"] . ")" : "");
    $data[] = $row;
}

echo json_encode($data);