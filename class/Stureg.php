<?php
require_once __DIR__ . "/../config.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

class Student
{
    private mysqli $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

  public function otp(){
    return str_pad(mt_rand(100000, 999999), 6, '0', STR_PAD_LEFT);
  }

  public function sentOtp($email, $otp){

    $googlePassword = "ggwtvmcgqeoyeajn";

    $mail = new PHPMailer(true);

    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'groupfifteen401@gmail.com';                     //SMTP username
    $mail->Password   = $googlePassword;                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('groupfifteen401@gmail.com');
    $mail->addAddress($email);   

    //Content
    $mail->isHTML(true);                                  
    $mail->Subject = 'Here is the subject';
    $mail->Body    = "This is your OTP Code $otp";
    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Message has been sent';
  }

    public function registerStudent(array $data): array
    {
        
        $otp = $this->otp();
        $first_name  = trim((string)($data["first_name"] ?? ""));
        $middle_name = trim((string)($data["middle_name"] ?? ""));
        $last_name   = trim((string)($data["last_name"] ?? ""));
        $student_id_no = trim((string)($data["student_id_no"] ?? ""));
        $email         = strtolower(trim((string)($data["email"] ?? "")));
        $password      = (string)($data["password"] ?? "");
        $confirm       = (string)($data["confirm_password"] ?? "");

        // These can come either as IDs (new) or strings (old)
        $department_id = (int)($data["department_id"] ?? 0);
        $program_id    = (int)($data["program_id"] ?? 0);

        $department_txt = trim((string)($data["department"] ?? ""));
        $program_txt    = trim((string)($data["program"] ?? ""));

        // Basic validation
        if ($first_name === "" || $last_name === "" || $student_id_no === "" || $email === "" || $password === "") {
            return ["success" => false, "error" => "Please fill in all required fields."];
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ["success" => false, "error" => "Invalid email address."];
        }
        if (strlen($password) < 6) {
            return ["success" => false, "error" => "Password must be at least 6 characters."];
        }
        if ($confirm !== "" && $password !== $confirm) {
            return ["success" => false, "error" => "Passwords do not match."];
        }

        if ($department_id > 0 && $department_txt === "") {
            $department_txt = $this->lookupDepartmentName($department_id) ?? "";
        }
        if ($program_id > 0 && $program_txt === "") {
            $program_txt = $this->lookupProgramName($program_id) ?? "";
        }

        if ($department_id > 0 && $department_txt === "") {
            return ["success" => false, "error" => "Selected department not found."];
        }
        if ($program_id > 0 && $program_txt === "") {
            return ["success" => false, "error" => "Selected program not found."];
        }

        // Duplicate checks
        if ($this->exists("SELECT 1 FROM students WHERE email = ? LIMIT 1", "s", [$email])) {
            return ["success" => false, "error" => "Email is already registered."];
        }
        if ($this->exists("SELECT 1 FROM students WHERE student_id_no = ? LIMIT 1", "s", [$student_id_no])) {
            return ["success" => false, "error" => "Student ID is already registered."];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $is_verified = 0;

        $hasDeptId = $this->columnExists("students", "department_id");
        $hasProgId = $this->columnExists("students", "program_id");

        if ($hasDeptId && $hasProgId) {
            $stmt = $this->conn->prepare("
                INSERT INTO students
                (first_name, middle_name, last_name, student_id_no, department, program, email, password, is_verified, department_id, program_id, otp)
                VALUES
                (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "ssssssssiiii",
                $first_name,
                $middle_name,
                $last_name,
                $student_id_no,
                $department_txt,
                $program_txt,
                $email,
                $hash,
                $is_verified,
                $department_id,
                $program_id,
                $otp
            );

        } else {

            $stmt = $this->conn->prepare("
                INSERT INTO students
                    (full_name, student_id_no, department, program, email, password, is_verified)
                VALUES
                    (?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param(
                "ssssssi",
                $full_name,
                $student_id_no,
                $department_txt,
                $program_txt,
                $email,
                $hash,
                $is_verified
            );
        }

        $ok = $stmt->execute();
        $stmt->close();

        if (!$ok) {
            return ["success" => false, "error" => "Registration failed. Please try again."];
        }
        $this->sentOtp($email, $otp);

        return [
            "success" => true,
            "message" => "Registered successfully! Your account is pending admin approval."
        ];
    }

    private function lookupDepartmentName(int $id): ?string
    {
        $stmt = $this->conn->prepare("SELECT name FROM departments WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row["name"] ?? null;
    }

    private function lookupProgramName(int $id): ?string
    {
        $stmt = $this->conn->prepare("SELECT name FROM programs WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row["name"] ?? null;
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

    private function columnExists(string $table, string $column): bool
{
    $sql = "
      SELECT 1
      FROM INFORMATION_SCHEMA.COLUMNS
      WHERE TABLE_SCHEMA = DATABASE()
        AND TABLE_NAME = ?
        AND COLUMN_NAME = ?
      LIMIT 1
    ";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ss", $table, $column);
    $stmt->execute();
    $res = $stmt->get_result();
    $ok = ($res && $res->num_rows > 0);
    $stmt->close();
    return $ok;
}

}
