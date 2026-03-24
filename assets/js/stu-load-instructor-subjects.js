document.addEventListener("DOMContentLoaded", () => {
  const instructorIdInput = document.getElementById("instructorId");
  const subjectSelect = document.getElementById("subjectId");
  const instructorResults = document.getElementById("instructorResults");

  async function loadSubjects(instructorId) {
    if (!subjectSelect) return;

    subjectSelect.innerHTML = `<option value="">-- Select Subject --</option>`;

    console.log("Selected instructorId:", instructorId);

    if (!instructorId) return;

    try {
      const url = `/ConsultLink/handlers/ajax_get_subjects_for_instructor.php?instructor_id=${encodeURIComponent(instructorId)}`;
      console.log("Fetching:", url);

      const res = await fetch(url);
      console.log("HTTP status:", res.status);

      const text = await res.text();
      console.log("Raw response:", text);

      const data = JSON.parse(text);

      subjectSelect.innerHTML = `<option value="">-- Select Subject --</option>`;

      if (!data.success || !Array.isArray(data.subjects) || data.subjects.length === 0) {
        const opt = document.createElement("option");
        opt.value = "";
        opt.textContent = "No matching subjects for this instructor";
        subjectSelect.appendChild(opt);
        return;
      }

      data.subjects.forEach(sub => {
        const opt = document.createElement("option");
        opt.value = sub.id;
        opt.textContent = `${sub.subject_code} - ${sub.name}`;
        subjectSelect.appendChild(opt);
      });
    } catch (err) {
      console.error("Load subjects error:", err);
      subjectSelect.innerHTML = `<option value="">Failed to load subjects</option>`;
    }
  }

  if (instructorResults) {
    instructorResults.addEventListener("click", () => {
      setTimeout(() => {
        loadSubjects(instructorIdInput?.value || "");
      }, 100);
    });
  }

  if (instructorIdInput) {
    instructorIdInput.addEventListener("change", function () {
      loadSubjects(this.value);
    });
  }
});