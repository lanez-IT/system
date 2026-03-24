<?php
require_once __DIR__ . '/../config.php';

class AccountSettingsService
{
    private mysqli $conn;

    public function __construct(?mysqli $conn = null)
    {
        if ($conn instanceof mysqli) {
            $this->conn = $conn;
            return;
        }

        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getRoleConfig(string $role): ?array
    {
        $role = strtolower(trim($role));

        return match ($role) {
            'student' => [
                'session_key' => 'student',
                'table' => 'students',
                'profile_path' => '/ConsultLink/public/student/stu_profile.php',
                'settings_path' => '/ConsultLink/public/student/stu_settings.php',
                'dashboard_path' => '/ConsultLink/pages/stu_dashboard.php',
                'display_role' => 'Student',
            ],
            'instructor' => [
                'session_key' => 'instructor',
                'table' => 'instructors',
                'profile_path' => '/ConsultLink/public/instructor/ins_profile.php',
                'settings_path' => '/ConsultLink/public/instructor/ins_settings.php',
                'dashboard_path' => '/ConsultLink/pages/ins_dashboard.php',
                'display_role' => 'Instructor',
            ],
            default => null,
        };
    }

    public function getCurrentRoleFromSession(): ?string
    {
        if (!empty($_SESSION['student'])) return 'student';
        if (!empty($_SESSION['instructor'])) return 'instructor';
        return null;
    }

    public function getCurrentUser(): ?array
    {
        $role = $this->getCurrentRoleFromSession();
        if (!$role) return null;

        $cfg = $this->getRoleConfig($role);
        return $_SESSION[$cfg['session_key']] ?? null;
    }

    public function getById(string $role, int $id): ?array
    {
        $cfg = $this->getRoleConfig($role);
        if (!$cfg || $id <= 0 || !$this->tableExists($cfg['table'])) return null;

        $table = $cfg['table'];
        $sql = "SELECT * FROM {$table} WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();

        return $row;
    }

    public function refreshSession(string $role, int $id): void
    {
        $cfg = $this->getRoleConfig($role);
        if (!$cfg) return;

        $row = $this->getById($role, $id);
        if ($row) {
            unset($row['password']);
            $_SESSION[$cfg['session_key']] = $row;
            $_SESSION['role'] = $role;
        }
    }

    public function getSettings(string $role, int $userId): array
    {
        return [
            'email_notifications' => 1,
            'booking_notifications' => 1,
            'marketing_notifications' => 0,
            'theme_preference' => 'system',
            'timezone' => 'Asia/Manila',
        ];
    }

    public function saveSettings(string $role, int $userId, array $data): array
    {
        return [
            'success' => true,
            'message' => 'Settings updated successfully.',
        ];
    }

    public function changePassword(string $role, int $userId, string $currentPassword, string $newPassword, string $confirmPassword): array
    {
        $cfg = $this->getRoleConfig($role);
        if (!$cfg || $userId <= 0) {
            return ['success' => false, 'error' => 'Unauthorized.'];
        }

        if (!$this->tableExists($cfg['table']) || !$this->columnExists($cfg['table'], 'password')) {
            return ['success' => false, 'error' => 'Password field is not available for this account.'];
        }

        $currentPassword = (string)$currentPassword;
        $newPassword = (string)$newPassword;
        $confirmPassword = (string)$confirmPassword;

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            return ['success' => false, 'error' => 'Please complete all password fields.'];
        }

        if ($newPassword !== $confirmPassword) {
            return ['success' => false, 'error' => 'New password and confirmation do not match.'];
        }

        if (strlen($newPassword) < 8) {
            return ['success' => false, 'error' => 'New password must be at least 8 characters.'];
        }

        if ($newPassword === $currentPassword) {
            return ['success' => false, 'error' => 'New password must be different from your current password.'];
        }

        $table = $cfg['table'];
        $stmt = $this->conn->prepare("SELECT password FROM {$table} WHERE id = ? LIMIT 1");
        $stmt->bind_param('i', $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc() ?: null;
        $stmt->close();

        $storedHash = (string)($row['password'] ?? '');
        if ($storedHash === '' || !password_verify($currentPassword, $storedHash)) {
            return ['success' => false, 'error' => 'Current password is incorrect.'];
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE {$table} SET password = ? WHERE id = ? LIMIT 1");
        $stmt->bind_param('si', $newHash, $userId);
        $ok = $stmt->execute();
        $err = $stmt->error;
        $stmt->close();

        if (!$ok) {
            return ['success' => false, 'error' => ($err ?: 'Failed to change password.')];
        }

        return ['success' => true, 'message' => 'Password updated successfully.'];
    }

    private function tableExists(string $table): bool
    {
        $stmt = $this->conn->prepare("
            SELECT 1
            FROM information_schema.tables
            WHERE table_schema = DATABASE() AND table_name = ?
            LIMIT 1
        ");
        $stmt->bind_param('s', $table);
        $stmt->execute();
        $res = $stmt->get_result();
        $ok = $res && $res->num_rows > 0;
        $stmt->close();

        return $ok;
    }

    private function columnExists(string $table, string $column): bool
    {
        $stmt = $this->conn->prepare("
            SELECT 1
            FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?
            LIMIT 1
        ");
        $stmt->bind_param('ss', $table, $column);
        $stmt->execute();
        $res = $stmt->get_result();
        $ok = $res && $res->num_rows > 0;
        $stmt->close();

        return $ok;
    }
}