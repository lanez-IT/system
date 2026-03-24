<?php

class Auth {
  private mysqli $conn;

  public function __construct(mysqli $conn) {
    $this->conn = $conn;
  }

  public function attempt(string $identifier, string $password): array {
    $identifier = trim($identifier);
    $isEmail = str_contains($identifier, "@");

    if ($isEmail) {
      $email = strtolower($identifier);

      $admin = $this->fetchOne("SELECT id, full_name, email, password FROM admins WHERE email=? LIMIT 1", "s", [$email]);
      if ($admin && password_verify($password, $admin["password"])) {
        return $this->ok("admin", $admin, "/ConsultLink/pages/admin_dashboard.php");
      }

      $ins = $this->fetchOne("SELECT * FROM instructors WHERE email=? LIMIT 1", "s", [$email]);
      if ($ins) {
        $v = strtolower(trim((string)($ins["is_active"] ?? "")));
        $active = ($v === "1" || $v === "true" || $v === "active" || $v === "yes");
        if ($active && password_verify($password, $ins["password"])) {
          return $this->ok("instructor", $ins, "/ConsultLink/pages/ins_dashboard.php");
        }
      }

      $stu = $this->fetchOne("SELECT * FROM students WHERE email=? LIMIT 1", "s", [$email]);
      if ($stu && password_verify($password, $stu["password"])) {
        if ((int)$stu["is_verified"] !== 1) {
          return $this->fail("Your account is pending admin approval.");
        }
        return $this->ok("student", $stu, "/ConsultLink/pages/stu_dashboard.php");
      }

      return $this->fail("Invalid credentials.");
    }

    $stu = $this->fetchOne("SELECT * FROM students WHERE TRIM(student_id_no)=TRIM(?) LIMIT 1", "s", [$identifier]);
    if (!$stu) return $this->fail("Student ID not found.");
    if (!password_verify($password, $stu["password"])) return $this->fail("Incorrect password.");
    if ((int)$stu["is_verified"] !== 1) return $this->fail("Your account is pending admin approval.");

    return $this->ok("student", $stu, "/ConsultLink/pages/stu_dashboard.php");
  }

  private function fetchOne(string $sql, string $types, array $params): ?array {
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ?: null;
  }

  private function ok(string $role, array $user, string $redirect): array {
    return ["success" => true, "role" => $role, "user" => $user, "redirect" => $redirect];
  }

  private function fail(string $error): array {
    return ["success" => false, "error" => $error];
  }
}
