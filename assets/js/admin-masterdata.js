document.addEventListener("DOMContentLoaded", () => {
  const dept = document.getElementById("departmentSelect");
  const prog = document.getElementById("programSelect");

  async function loadPrograms(deptId, currentId) {
    if (!prog) return;
    prog.innerHTML = `<option value="0">Loading...</option>`;

    try {
      const res = await fetch(`/ConsultLink/handlers/ajax_get_programs.php?department_id=${encodeURIComponent(deptId)}`);
      const data = await res.json();

      prog.innerHTML = `<option value="0">-- None --</option>`;
      data.forEach(p => {
        const opt = document.createElement("option");
        opt.value = p.id;
        opt.textContent = p.name;
        if (String(p.id) === String(currentId)) opt.selected = true;
        prog.appendChild(opt);
      });
    } catch (e) {
      prog.innerHTML = `<option value="0">Failed to load</option>`;
    }
  }

  if (dept && prog) {
    const current = prog.getAttribute("data-current") || "0";

    if (dept.value && dept.value !== "0") {
      loadPrograms(dept.value, current);
    }

    dept.addEventListener("change", () => {
      if (dept.value === "0") {
        prog.innerHTML = `<option value="0">-- Select department first --</option>`;
        return;
      }
      loadPrograms(dept.value, "0");
    });
  }
});
