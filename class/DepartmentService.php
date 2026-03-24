<?php
class DepartmentService {
  private mysqli $conn;
  public function __construct(mysqli $conn) { $this->conn = $conn; }

  public function getDepartment(int $id): ?array {
  $stmt = $this->conn->prepare("SELECT id, name, created_at FROM departments WHERE id=? LIMIT 1");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $row = $stmt->get_result()->fetch_assoc();
  $stmt->close();
  return $row ?: null;
}


  public function add(string $name): bool {
    $name = trim($name);
    if ($name === "") return false;
    $stmt = $this->conn->prepare("INSERT INTO departments (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
  }

  public function delete(int $id): bool {
    $stmt = $this->conn->prepare("DELETE FROM departments WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
  }

  public function updateDepartment(int $id, string $name): array
{
    $name = trim($name);

    if ($id <= 0 || $name === "") {
        return ["success" => false, "error" => "Invalid department data."];
    }

    $stmt = $this->conn->prepare("
        UPDATE departments
        SET name = ?
        WHERE id = ?
        LIMIT 1
    ");
    $stmt->bind_param("si", $name, $id);

    $ok = $stmt->execute();
    $stmt->close();

    return $ok
        ? ["success" => true, "message" => "Department updated successfully."]
        : ["success" => false, "error" => "Failed to update department."];
}
}
