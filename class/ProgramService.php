<?php
class ProgramService {
  private mysqli $conn;
  public function __construct(mysqli $conn) { $this->conn = $conn; }

  public function allWithDept(): mysqli_result {
    return $this->conn->query("
      SELECT p.id, p.name, p.created_at, d.name AS department
      FROM programs p
      JOIN departments d ON d.id = p.department_id
      ORDER BY d.name ASC, p.name ASC
    ");
  }

  public function byDepartment(int $departmentId): array {
    $stmt = $this->conn->prepare("SELECT id, name FROM programs WHERE department_id=? ORDER BY name ASC");
    $stmt->bind_param("i", $departmentId);
    $stmt->execute();
    $res = $stmt->get_result();
    $rows = [];
    while ($r = $res->fetch_assoc()) $rows[] = $r;
    $stmt->close();
    return $rows;
  }

  public function add(int $departmentId, string $name): bool {
    $name = trim($name);
    if ($departmentId <= 0 || $name === "") return false;
    $stmt = $this->conn->prepare("INSERT INTO programs (department_id, name) VALUES (?, ?)");
    $stmt->bind_param("is", $departmentId, $name);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
  }

  public function delete(int $id): bool {
    $stmt = $this->conn->prepare("DELETE FROM programs WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
  }

  public function getDepartments(): array {
    $res = $this->conn->query("SELECT id, name FROM departments ORDER BY name ASC");
    $rows = [];
    while ($res && ($r = $res->fetch_assoc())) $rows[] = $r;
    return $rows;
  }

  public function getProgram(int $id): ?array {
    if ($id <= 0) return null;

    $stmt = $this->conn->prepare("SELECT id, department_id, name FROM programs WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $row ?: null;
  }

public function update(int $id, int $departmentId, string $name): array {
  $name = trim($name);

  if ($id <= 0 || $departmentId <= 0 || $name === "") {
    return ["success" => false, "error" => "Invalid program data."];
  }

  $stmt = $this->conn->prepare("UPDATE programs SET department_id=?, name=? WHERE id=? LIMIT 1");
  $stmt->bind_param("isi", $departmentId, $name, $id);
  $ok = $stmt->execute();
  $stmt->close();

  return $ok
    ? ["success" => true, "message" => "Program updated successfully."]
    : ["success" => false, "error" => "Failed to update program."];
}


}
