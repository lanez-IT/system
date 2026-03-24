(function () {
  const modal = document.getElementById("adminModal");
  const frame = document.getElementById("adminModalFrame");
  const titleEl = document.getElementById("adminModalTitle");
  const openFull = document.getElementById("adminModalOpenFull");

  if (!modal || !frame || !titleEl || !openFull) return;

  function openModal({ title, url }) {
    titleEl.textContent = title || "Quick Add";
    frame.src = url || "about:blank";
    openFull.href = url || "#";

    modal.classList.add("is-open");
    modal.setAttribute("aria-hidden", "false");
    document.body.classList.add("modal-open");
  }

  function closeModal() {
    modal.classList.remove("is-open");
    modal.setAttribute("aria-hidden", "true");
    document.body.classList.remove("modal-open");
    frame.src = "about:blank";
  }

  document.addEventListener("click", (e) => {
    const btn = e.target.closest("[data-modal]");
    if (btn) {
      e.preventDefault();
      openModal({
        title: btn.getAttribute("data-title"),
        url: btn.getAttribute("data-url"),
      });
      return;
    }

    if (e.target.closest("[data-close]")) {
      e.preventDefault();
      closeModal();
    }
  });
  window.addEventListener("message", (event) => {
  if (!event?.data) return;
  if (event.data.type === "ADMIN_MODAL_DONE") {
    // close modal
    const modal = document.getElementById("adminModal");
    const frame = document.getElementById("adminModalFrame");
    if (modal) modal.classList.remove("is-open");
    document.body.classList.remove("modal-open");
    if (frame) frame.src = "about:blank";

    // refresh dashboard to reflect new data
    window.location.reload();
  }
  });

  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && modal.classList.contains("is-open")) closeModal();
  });
  
})();

  // --- Existing Dropdown Logic ---
  const ddBtn = document.getElementById("adminDdBtn");
  const ddMenu = document.getElementById("adminDdMenu");

  ddBtn?.addEventListener("click", () => ddMenu.classList.toggle("hidden"));

  document.addEventListener("click", (e) => {
    if (!ddMenu || ddMenu.classList.contains("hidden")) return;
    if (ddBtn.contains(e.target) || ddMenu.contains(e.target)) return;
    ddMenu.classList.add("hidden");
  });

  // --- NEW Search Logic ---
  document.getElementById("instructorSearch").addEventListener("keyup", function() {
    var input, filter, table, tr, td, i, txtValue;
    input = document.getElementById("instructorSearch");
    filter = input.value.toUpperCase();
    table = document.getElementById("instructorTable");
    tr = table.getElementsByTagName("tr");

    // Loop through all table rows, and hide those who don't match the search query
    for (i = 1; i < tr.length; i++) { // Start at 1 to skip the header row
      td = tr[i].getElementsByTagName("td")[0]; // Column 0 is Name
      if (td) {
        txtValue = td.textContent || td.innerText;
        if (txtValue.toUpperCase().indexOf(filter) > -1) {
          tr[i].style.display = "";
        } else {
          tr[i].style.display = "none";
        }
      }
    }
  });
