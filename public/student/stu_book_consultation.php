<?php
session_start();
if (empty($_SESSION["student"])) {
  header("Location: /ConsultLink/pages/login.php");
  exit;
}
$student = $_SESSION["student"];

require_once __DIR__ . "/../../class/BookingFormService.php";

$svc = new BookingFormService();
$subjects = $svc->getSubjectsForStudent((int)$student["id"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ConsultLink | Book Consultation</title>
  <link rel="stylesheet" href="/ConsultLink/assets/css/stu_book_consultation.css">
</head>
<body>
<div class="wrap">
  <div class="card">
    <div id="msg" class="msg"></div>
    <h1>Book Consultation</h1>
    <p class="muted">Send an academic consultation request to your instructor.</p>

    <form id="bookingForm">
      <label>Search Instructor</label>
      <input type="text" id="instructorSearch" placeholder="Type instructor name..." autocomplete="off" required />
      <input type="hidden" id="instructorId" name="instructor_id" />
      <div id="instructorResults" class="search-results"></div>

      <label>Subject</label>
      <select id="subjectId" name="subject_id" required>
        <option value="">-- Select Subject --</option>
        <?php foreach ($subjects as $s): ?>
          <option value="<?= (int)$s["id"] ?>">
            <?= htmlspecialchars(($s["subject_code"] ?? "") . " - " . ($s["name"] ?? "")) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label>Section</label>
      <select id="sectionId" name="section_id">
        <option value="">-- Select Section --</option>
      </select>

      <label>Date</label>
      <input id="bookingDate" name="booking_date" type="date" required />

      <div class="slot-head">
        <div>
          <label>Available Slots</label>
          <div class="hint">Pick one slot after selecting the instructor and date.</div>
        </div>
      </div>

      <div id="slots" class="slots"></div>

      <input type="hidden" id="startTime" name="start_time" />
      <input type="hidden" id="endTime" name="end_time" />

      <label>Note (optional)</label>
      <textarea id="note" name="note" maxlength="1000" placeholder="Reason/message..."></textarea>

      <button class="btn" id="submitBtn" type="submit" disabled>Send Booking Request</button>
    </form>

    <div class="links">
      <a href="/ConsultLink/pages/stu_dashboard.php">← Back to Dashboard</a>
      <a href="/ConsultLink/public/student/stu_my_bookings.php">My Bookings →</a>
    </div>
  </div>
</div>

<script>
  window.__STUDENT_ID__ = <?= (int)$student["id"] ?>;
</script>
<script src="/ConsultLink/assets/js/stu-book-sections.js"></script>
<script src="/ConsultLink/assets/js/stu_book_consultation.js"></script>
<script src="/ConsultLink/assets/js/stu-load-instructor-subjects.js"></script>
</body>
</html>
