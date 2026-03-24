(() => {
  const subject = document.getElementById("subjectId");
  const dateEl = document.getElementById("bookingDate");
  const section = document.getElementById("sectionId");

  if (!subject || !dateEl || !section) return;

  async function loadSections() {
    section.innerHTML = `<option value="">-- Select Section --</option>`;

    if (!subject.value || !dateEl.value) return;

    try {
      const url = `/ConsultLink/handlers/student_sections_for_subject.php?subject_id=${encodeURIComponent(subject.value)}&booking_date=${encodeURIComponent(dateEl.value)}`;
      const res = await fetch(url, { credentials: "same-origin" });
      const data = await res.json();

      console.log("sections response:", data);

      (data.sections || []).forEach(sec => {
        const opt = document.createElement("option");
        opt.value = String(sec.id);
        opt.textContent = sec.section_name;
        section.appendChild(opt);
      });
    } catch (err) {
      console.error("Failed to load sections:", err);
    }
  }

  subject.addEventListener("change", loadSections);
  dateEl.addEventListener("change", loadSections);
})();