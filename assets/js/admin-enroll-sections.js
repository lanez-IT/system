(() => {
  const subj = document.getElementById("subjectSelect");
  const sec  = document.getElementById("sectionSelect");
  const sy   = document.getElementById("syInput");
  const sem  = document.getElementById("semInput");
  if (!subj || !sec || !sy || !sem) return;

  async function loadSections() {
    sec.innerHTML = `<option value="">No section</option>`;
    const subjectId = subj.value;
    if (!subjectId) return;

    const url = `/ConsultLink/handlers/admin_sections_for_subject_term.php?subject_id=${encodeURIComponent(subjectId)}&sy=${encodeURIComponent(sy.value)}&sem=${encodeURIComponent(sem.value)}`;
    const res = await fetch(url, { credentials: "same-origin" });
    const data = await res.json();

    (data.sections || []).forEach(x => {
      const opt = document.createElement("option");
      opt.value = String(x.id);
      opt.textContent = x.section_name;
      sec.appendChild(opt);
    });
  }

  subj.addEventListener("change", loadSections);
  loadSections();
})();
