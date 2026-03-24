(() => {
  const deptSelect = document.getElementById("deptSelect");
  const progSelect = document.getElementById("progSelect");
  if (!deptSelect || !progSelect) return;

  async function loadPrograms(deptId, selectedId = 0) {
    progSelect.innerHTML = `<option value="0">All Programs</option>`;
    if (!deptId || Number(deptId) <= 0) return;

    const res = await fetch(`/ConsultLink/handlers/admin_students_programs.php?department_id=${encodeURIComponent(deptId)}`);
    const data = await res.json();

    (data.programs || []).forEach(p => {
      const opt = document.createElement("option");
      opt.value = String(p.id);
      opt.textContent = p.name;
      if (Number(p.id) === Number(selectedId)) opt.selected = true;
      progSelect.appendChild(opt);
    });
  }

  const selected = Number(progSelect.dataset.selected || 0);
  loadPrograms(deptSelect.value, selected);

  deptSelect.addEventListener("change", () => {
    // reset program when department changes
    loadPrograms(deptSelect.value, 0);
  });
})();