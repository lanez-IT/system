<?php
require_once __DIR__ . "/../config.php";

class InstructorService
{
    private mysqli $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function listAll(): array
    {
        $sql = "
          SELECT i.id, i.first_name, i.middle_name, i.last_name, i.position, i.employee_id_no, i.email, i.is_active,
                 d.name AS department_name,
                 p.name AS program_name
          FROM instructors i
          LEFT JOIN departments d ON d.id = i.department_id
          LEFT JOIN programs p ON p.id = i.program_id
          ORDER BY i.last_name ASC, i.first_name ASC
        ";

        $res = $this->conn->query($sql);
        if (!$res) return [];

        $rows = [];
        while ($r = $res->fetch_assoc()) {
            $r["subjects"] = $this->getInstructorSubjects((int)$r["id"]);
            $rows[] = $r;
        }
        return $rows;
    }

    public function getInstructorSubjects(int $instructorId): array
    {
        $stmt = $this->conn->prepare("
          SELECT s.id, s.subject_code, s.name
          FROM instructor_subjects isub
          JOIN subjects s ON s.id = isub.subject_id
          WHERE isub.instructor_id = ?
          ORDER BY s.subject_code ASC
        ");
        $stmt->bind_param("i", $instructorId);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($r = $res->fetch_assoc()) $rows[] = $r;
        $stmt->close();
        return $rows;
    }

    public function create(array $data): array
    {
        $first_name     = trim((string)($data["first_name"] ?? ""));
        $middle_name    = trim((string)($data["middle_name"] ?? ""));
        $last_name      = trim((string)($data["last_name"] ?? ""));
        $position       = trim((string)($data["position"] ?? ""));
        $employee_id_no = trim((string)($data["employee_id_no"] ?? ""));
        $email          = strtolower(trim((string)($data["email"] ?? "")));
        $password       = (string)($data["password"] ?? "");
        $department_id  = (int)($data["department_id"] ?? 0);
        $program_id     = (int)($data["program_id"] ?? 0);
        $subject_ids    = $data["subject_ids"] ?? [];
        $is_active      = 1;

        if ($first_name === "" || $last_name === "" || $position === "" || $employee_id_no === "" || $email === "" || $password === "") {
            return ["success" => false, "error" => "Please fill in all required fields."];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ["success" => false, "error" => "Invalid email address."];
        }
        if (strlen($password) < 6) {
            return ["success" => false, "error" => "Password must be at least 6 characters."];
        }

        // duplicates
        if ($this->exists("SELECT 1 FROM instructors WHERE email = ? LIMIT 1", "s", [$email])) {
            return ["success" => false, "error" => "Instructor email already exists."];
        }
        if ($this->exists("SELECT 1 FROM instructors WHERE employee_id_no = ? LIMIT 1", "s", [$employee_id_no])) {
            return ["success" => false, "error" => "Employee ID already exists."];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        // Insert instructor
        $stmt = $this->conn->prepare("
          INSERT INTO instructors (first_name, middle_name, last_name, position, employee_id_no, email, password, is_active, department_id, program_id)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("sssssssiii", $first_name, $middle_name, $last_name, $position, $employee_id_no, $email, $hash, $is_active, $department_id, $program_id);

        $ok = $stmt->execute();
        $newId = $stmt->insert_id;
        $stmt->close();

        if (!$ok || $newId <= 0) {
            return ["success" => false, "error" => "Failed to add instructor."];
        }

        // Assign subjects
        $this->setSubjects($newId, $subject_ids);

        return ["success" => true, "message" => "Instructor added successfully."];
    }

    public function toggleActive(int $id): bool
    {
        $row = $this->fetchOne("SELECT is_active FROM instructors WHERE id=? LIMIT 1", "i", [$id]);
        if (!$row) return false;

        $v = strtolower(trim((string)$row["is_active"]));
        $active = ($v === "1" || $v === "true" || $v === "active" || $v === "yes");

        $newVal = $active ? 0 : 1;

        $stmt = $this->conn->prepare("UPDATE instructors SET is_active=? WHERE id=? LIMIT 1");
        $stmt->bind_param("ii", $newVal, $id);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM instructors WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function setSubjects(int $instructorId, $subjectIds): void
    {
        // Normalize ids
        $ids = [];
        if (is_array($subjectIds)) {
            foreach ($subjectIds as $sid) {
                $sid = (int)$sid;
                if ($sid > 0) $ids[] = $sid;
            }
        }
        $ids = array_values(array_unique($ids));

        // Clear existing
        $stmt = $this->conn->prepare("DELETE FROM instructor_subjects WHERE instructor_id=?");
        $stmt->bind_param("i", $instructorId);
        $stmt->execute();
        $stmt->close();

        if (count($ids) === 0) return;

        // Insert new
        $stmt = $this->conn->prepare("INSERT INTO instructor_subjects (instructor_id, subject_id) VALUES (?, ?)");
        foreach ($ids as $sid) {
            $stmt->bind_param("ii", $instructorId, $sid);
            $stmt->execute();
        }
        $stmt->close();
    }

    public function getDepartments(): array
    {
        $res = $this->conn->query("SELECT id, name FROM departments ORDER BY name ASC");
        $rows = [];
        while ($res && ($r = $res->fetch_assoc())) $rows[] = $r;
        return $rows;
    }

    public function getSubjects(): array
    {
        $res = $this->conn->query("SELECT id, subject_code, name FROM subjects ORDER BY subject_code ASC");
        $rows = [];
        while ($res && ($r = $res->fetch_assoc())) $rows[] = $r;
        return $rows;
    }

    private function exists(string $sql, string $types, array $params): bool
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $res = $stmt->get_result();
        $found = ($res && $res->num_rows > 0);
        $stmt->close();
        return $found;
    }

    private function fetchOne(string $sql, string $types, array $params): ?array
    {
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function getById(int $id): ?array
{
    $stmt = $this->conn->prepare("
      SELECT id, first_name, middle_name, last_name, position, employee_id_no, email, is_active, department_id, program_id
      FROM instructors
      WHERE id = ?
      LIMIT 1
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) return null;

    $row["subject_ids"] = $this->getInstructorSubjectIds($id);
    return $row;
}

public function getInstructorSubjectIds(int $instructorId): array
{
    $stmt = $this->conn->prepare("SELECT subject_id FROM instructor_subjects WHERE instructor_id = ?");
    $stmt->bind_param("i", $instructorId);
    $stmt->execute();
    $res = $stmt->get_result();
    $ids = [];
    while ($r = $res->fetch_assoc()) $ids[] = (int)$r["subject_id"];
    $stmt->close();
    return $ids;
}

public function updateInfo(int $id, array $data): array
{
    $first_name    = trim((string)($data["first_name"] ?? ""));
    $middle_name   = trim((string)($data["middle_name"] ?? ""));
    $last_name     = trim((string)($data["last_name"] ?? ""));
    $position      = trim((string)($data["position"] ?? ""));
    $employee_id   = trim((string)($data["employee_id_no"] ?? ""));
    $email         = strtolower(trim((string)($data["email"] ?? "")));
    $department_id = (int)($data["department_id"] ?? 0);
    $program_id    = (int)($data["program_id"] ?? 0);
    $subject_ids   = $data["subject_ids"] ?? [];

    if ($id <= 0) return ["success" => false, "error" => "Invalid instructor."];
    if ($first_name === "" || $last_name === "" || $position === "" || $employee_id === "" || $email === "") {
        return ["success" => false, "error" => "First name, last name, position, employee ID, and email are required."];
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ["success" => false, "error" => "Invalid email address."];
    }

    // Prevent duplicate email (other instructors)
    $stmt = $this->conn->prepare("SELECT 1 FROM instructors WHERE email=? AND id<>? LIMIT 1");
    $stmt->bind_param("si", $email, $id);
    $stmt->execute();
    $dup = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    if ($dup) return ["success" => false, "error" => "Email is already used by another instructor."];

    // Prevent duplicate employee id (other instructors)
    $stmt = $this->conn->prepare("SELECT 1 FROM instructors WHERE employee_id_no=? AND id<>? LIMIT 1");
    $stmt->bind_param("si", $employee_id, $id);
    $stmt->execute();
    $dup2 = $stmt->get_result()->num_rows > 0;
    $stmt->close();
    if ($dup2) return ["success" => false, "error" => "Employee ID is already used by another instructor."];

    $stmt = $this->conn->prepare("
      UPDATE instructors
      SET first_name=?, middle_name=?, last_name=?, position=?, employee_id_no=?, email=?, department_id=?, program_id=?
      WHERE id=?
      LIMIT 1
    ");
    $stmt->bind_param("ssssssiii", $first_name, $middle_name, $last_name, $position, $employee_id, $email, $department_id, $program_id, $id);
    $ok = $stmt->execute();
    $stmt->close();

    if (!$ok) return ["success" => false, "error" => "Failed to update instructor."];

    // Update subjects using your existing method
    $this->setSubjects($id, $subject_ids);

    return ["success" => true, "message" => "Instructor updated successfully."];
}

public function resetPassword(int $id, string $newPassword): array
{
    $newPassword = (string)$newPassword;

    if ($id <= 0) return ["success" => false, "error" => "Invalid instructor."];
    if (strlen($newPassword) < 6) {
        return ["success" => false, "error" => "Password must be at least 6 characters."];
    }

    $hash = password_hash($newPassword, PASSWORD_DEFAULT);

    $stmt = $this->conn->prepare("UPDATE instructors SET password=? WHERE id=? LIMIT 1");
    $stmt->bind_param("si", $hash, $id);
    $ok = $stmt->execute();
    $stmt->close();

    return $ok
      ? ["success" => true, "message" => "Password reset successfully."]
      : ["success" => false, "error" => "Failed to reset password."];
}

}
