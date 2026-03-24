<?php
require_once __DIR__ . "/../config.php";

class ScheduleService
{
    private mysqli $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getByInstructor(int $instructorId): array
    {
        $stmt = $this->conn->prepare("
            SELECT id, booking_date, start_time, end_time, slot_minutes
            FROM instructor_schedules
            WHERE instructor_id = ?
            ORDER BY start_time ASC
        ");
        $stmt->bind_param("i", $instructorId);
        $stmt->execute();
        $res = $stmt->get_result();

        $rows = [];
        while ($r = $res->fetch_assoc()) {
            $rows[] = $r;
        }
        $stmt->close();

        return $rows;
    }

    public function add(int $instructorId, string $bookingDate, string $start, string $end, int $slot): array
    {
        if ($instructorId <= 0) return ["success"=>false,"error"=>"Invalid instructor."];
        if ($start >= $end) return ["success"=>false,"error"=>"End time must be after start time."];
        if ($slot < 5) return ["success"=>false,"error"=>"Slot must be at least 5 minutes."];

        $stmt = $this->conn->prepare("
            INSERT INTO instructor_schedules
            (instructor_id, booking_date, start_time, end_time, slot_minutes)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("isssi", $instructorId, $bookingDate, $start, $end, $slot);

        $ok = $stmt->execute();
        $stmt->close();

        return $ok
            ? ["success"=>true,"message"=>"Schedule added."]
            : ["success"=>false,"error"=>"Failed to add schedule."];
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM instructor_schedules WHERE id=? LIMIT 1");
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getAllInstructors(): array
{
    $res = $this->conn->query("
        SELECT id, CONCAT(first_name, ' ', IFNULL(middle_name, ''), ' ', last_name) AS full_name 
        FROM instructors 
        ORDER BY first_name ASC
    ");

    $rows = [];
    while ($res && ($r = $res->fetch_assoc())) {
        $rows[] = $r;
    }
    return $rows;
}

public function getOne(int $id): ?array
{
    if ($id <= 0) return null;

    $stmt = $this->conn->prepare("
        SELECT s.id, s.instructor_id, i.first_name AS instructor_name,
               s.start_time, s.end_time, s.slot_minutes
        FROM instructor_schedules s
        JOIN instructors i ON i.id = s.instructor_id
        WHERE s.id = ?
        LIMIT 1
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $row ?: null;
}
    public function update(
        int $id,
        string $bookingDate,
        string $startTime,
        string $endTime,
        int $slotMinutes
    ): array
    {
        if ($id <= 0) return ["success" => false, "error" => "Invalid schedule."];
        if ($startTime >= $endTime) return ["success" => false, "error" => "End time must be after start time."];
        if ($slotMinutes < 5) return ["success" => false, "error" => "Slot must be at least 5 minutes."];

        $stmt = $this->conn->prepare("
            UPDATE instructor_schedules
            SET booking_date = ?, start_time = ?, end_time = ?, slot_minutes = ?
            WHERE id = ?
            LIMIT 1
        ");
        $stmt->bind_param("sssii", $bookingDate, $startTime, $endTime, $slotMinutes, $id);

        $ok = $stmt->execute();
        $stmt->close();

    return $ok
        ? ["success" => true, "message" => "Schedule updated successfully."]
        : ["success" => false, "error" => "Failed to update schedule."];
    }

    public function getByInstructorAndDate(int $instructorId, string $bookingDate): array
{
  $sql = "SELECT id, start_time, end_time, slot_minutes
          FROM instructor_schedules
          WHERE instructor_id = ?
            AND booking_date = ?
          ORDER BY start_time ASC";

  $stmt = $this->db->prepare($sql);
  $stmt->bind_param("is", $instructorId, $bookingDate);
  $stmt->execute();
  $res = $stmt->get_result();
  return $res->fetch_all(MYSQLI_ASSOC);
}


}
