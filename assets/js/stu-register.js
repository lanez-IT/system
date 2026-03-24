document.addEventListener("DOMContentLoaded", () => {
  const dept = document.getElementById("department_id");
  const prog = document.getElementById("program_id");

  const modal = document.getElementById("passwordModal");
  const hiddenPassword = document.getElementById("hiddenPassword");
  const pw = document.getElementById("password");
  const cpw = document.getElementById("confirmPassword");
  const err = document.getElementById("passwordError");
  const form = document.getElementById("stuRegForm");

  async function loadPrograms(deptId) {
    prog.innerHTML = `<option value="">Loading...</option>`;
    try {
      const res = await fetch(`/ConsultLink/handlers/ajax_get_programs.php?department_id=${encodeURIComponent(deptId)}`);
      const data = await res.json();

      prog.innerHTML = `<option value="">Choose Program</option>`;
      data.forEach(p => {
        const opt = document.createElement("option");
        opt.value = p.id;
        opt.textContent = p.name;
        prog.appendChild(opt);
      });
    } catch (e) {
      prog.innerHTML = `<option value="">Failed to load programs</option>`;
      console.error("Load programs error:", e);
    }
  }

  if (dept) {
    dept.addEventListener("change", () => {
      const v = dept.value;
      if (!v) {
        prog.innerHTML = `<option value="">Choose Program</option>`;
        return;
      }
      loadPrograms(v);
    });

    // If department already has value, load programs on page load
    if (dept.value) loadPrograms(dept.value);
  }

  // Password modal functions (no inline JS)
  window.openPasswordModal = function () {
    if (modal) modal.style.display = "flex";
  };

  window.submitWithPassword = function () {
    const password = pw.value.trim();
    const confirm = cpw.value.trim();

    if (password.length < 6 || password !== confirm) {
      err.style.display = "block";
      err.textContent = "Passwords must match and be at least 6 characters.";
      return;
    }

    err.style.display = "none";
    hiddenPassword.value = password;
    form.submit();
  };
});
