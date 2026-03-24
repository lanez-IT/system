<?php
require_once __DIR__ . '/../config.php';

class NotificationService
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

    public function create(string $role, int $userId, string $title, string $message, string $linkUrl = ''): bool
    {
        if ($userId <= 0 || trim($title) === '') return false;
        if (!$this->ensureTable()) return false;

        $title = trim($title);
        $message = trim($message);
        $linkUrl = trim($linkUrl);
        $stmt = $this->conn->prepare("INSERT INTO notifications (user_role, user_id, title, message, link_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sisss', $role, $userId, $title, $message, $linkUrl);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function listForUser(string $role, int $userId, int $limit = 10): array
    {
        if ($userId <= 0 || !$this->ensureTable()) return [];
        $limit = max(1, min(50, $limit));
        $stmt = $this->conn->prepare("SELECT id, title, message, link_url, is_read, created_at FROM notifications WHERE user_role = ? AND user_id = ? ORDER BY created_at DESC, id DESC LIMIT {$limit}");
        $stmt->bind_param('si', $role, $userId);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = [];
        while ($res && ($r = $res->fetch_assoc())) $rows[] = $r;
        $stmt->close();
        return $rows;
    }

    public function unreadCount(string $role, int $userId): int
    {
        if ($userId <= 0 || !$this->ensureTable()) return 0;
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS c FROM notifications WHERE user_role = ? AND user_id = ? AND is_read = 0");
        $stmt->bind_param('si', $role, $userId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc() ?: ['c' => 0];
        $stmt->close();
        return (int)$row['c'];
    }

    public function markAllRead(string $role, int $userId): bool
    {
        if ($userId <= 0 || !$this->ensureTable()) return false;
        $stmt = $this->conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_role = ? AND user_id = ? AND is_read = 0");
        $stmt->bind_param('si', $role, $userId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    private function ensureTable(): bool
    {
        $sql = "CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_role VARCHAR(30) NOT NULL,
            user_id INT NOT NULL,
            title VARCHAR(180) NOT NULL,
            message TEXT NULL,
            link_url VARCHAR(255) NULL,
            is_read TINYINT(1) NOT NULL DEFAULT 0,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            KEY idx_notifications_lookup (user_role, user_id, is_read, created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        return (bool)$this->conn->query($sql);
    }
}
