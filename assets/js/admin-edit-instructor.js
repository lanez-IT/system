document.addEventListener("DOMContentLoaded", () => {
  const dept = document.getElementById("department_id");
  const prog = document.getElementById("program_id");

  async function loadPrograms(deptId, currentProgramId) {
    prog.innerHTML = `<option value="0">Loading...</option>`;
    try {
      const res = await fetch(`/ConsultLink/handlers/ajax_get_programs.php?department_id=${encodeURIComponent(deptId)}`);
      const data = await res.json();

      prog.innerHTML = `<option value="0">-- None --</option>`;
      data.forEach(p => {
        const opt = document.createElement("option");
        opt.value = p.id;
        opt.textContent = p.name;
        if (currentProgramId && String(p.id) === String(currentProgramId)) opt.selected = true;
        prog.appendChild(opt);
      });
    } catch (e) {
      console.error(e);
      prog.innerHTML = `<option value="0">Failed to load</option>`;
    }
  }

  if (dept && prog) {
    const currentProgramId = prog.getAttribute("data-current-program") || "0";

    if (dept.value && dept.value !== "0") {
      loadPrograms(dept.value, currentProgramId);
    }

    dept.addEventListener("change", () => {
      const v = dept.value;
      if (!v || v === "0") {
        prog.innerHTML = `<option value="0">-- Select department first --</option>`;
        return;
      }
      loadPrograms(v, "0");
    });
  }

  document.addEventListener("click", (e) => {
    const btn = e.target.closest("[data-confirm]");
    if (!btn) return;
    const msg = btn.getAttribute("data-confirm") || "Are you sure?";
    if (!confirm(msg)) e.preventDefault();
  });
});
