// /ConsultLink/assets/js/student_update_profile.js
(function () {
  const deptEl = document.getElementById("department_id");
  const progEl = document.getElementById("program_id");
  if (!deptEl || !progEl) return;

  const currentProgramId = Number(
    document.body?.dataset?.currentProgramId || 0
  );

  async function loadPrograms(deptId, selectedProgramId = 0) {
    progEl.innerHTML = '<option value="">Choose Program</option>';
    if (!deptId) return;

    try {
      const res = await fetch(
        `/ConsultLink/handlers/get_programs.php?department_id=${encodeURIComponent(deptId)}`,
        { credentials: "same-origin" }
      );
      const data = await res.json();
      if (!data?.success) return;

      (data.programs || []).forEach((p) => {
        const opt = document.createElement("option");
        opt.value = p.id;
        opt.textContent = p.name;
        if (Number(p.id) === Number(selectedProgramId)) opt.selected = true;
        progEl.appendChild(opt);
      });
    } catch (_) {
      // fail silently; UI stays usable
    }
  }

  deptEl.addEventListener("change", () => loadPrograms(deptEl.value, 0));
  loadPrograms(deptEl.value, currentProgramId);
})();
