document.addEventListener("DOMContentLoaded", () => {
  const dept = document.getElementById("department_id");
  const prog = document.getElementById("program_id");

  async function loadPrograms(deptId) {
    prog.innerHTML = `<option value="0">Loading...</option>`;
    try {
      const res = await fetch(`/ConsultLink/handlers/ajax_get_programs.php?department_id=${encodeURIComponent(deptId)}`);
      const data = await res.json();
      prog.innerHTML = `<option value="0">-- None --</option>`;
      data.forEach(p => {
        const opt = document.createElement("option");
        opt.value = p.id;
        opt.textContent = p.name;
        prog.appendChild(opt);
      });
    } catch (e) {
      console.error(e);
      prog.innerHTML = `<option value="0">Failed to load</option>`;
    }
  }

  if (dept && prog) {
    dept.addEventListener("change", () => {
      const v = dept.value;
      if (!v || v === "0") {
        prog.innerHTML = `<option value="0">-- Select department first --</option>`;
        return;
      }
      loadPrograms(v);
    });
  }

  document.addEventListener("click", (e) => {
    const btn = e.target.closest("[data-confirm]");
    if (!btn) return;
    const msg = btn.getAttribute("data-confirm") || "Are you sure?";
    if (!confirm(msg)) e.preventDefault();
  });
});
