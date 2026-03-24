document.addEventListener("DOMContentLoaded", () => {
  const instructorSearch = document.getElementById("instructorSearch");
  const instructorIdEl = document.getElementById("instructorId");
  const instructorResults = document.getElementById("instructorResults");
  const subjectEl = document.getElementById("subjectId");
  const sectionEl = document.getElementById("sectionId");

  const dateEl = document.getElementById("bookingDate");
  const slotsEl = document.getElementById("slots");
  const startTimeEl = document.getElementById("startTime");
  const endTimeEl = document.getElementById("endTime");
  const submitBtn = document.getElementById("submitBtn");
  const formEl = document.getElementById("bookingForm");
  const noteEl = document.getElementById("note");
  const msgEl = document.getElementById("msg");

  let instructorTimer = null;

  function showMsg(text, type = "info") {
    msgEl.textContent = text;
    msgEl.className = `msg ${type}`;
    setTimeout(() => {
      msgEl.textContent = "";
      msgEl.className = "msg";
    }, 4500);
  }

  function escapeHtml(str) {
    return String(str ?? "")
      .replaceAll("&", "&amp;")
      .replaceAll("<", "&lt;")
      .replaceAll(">", "&gt;")
      .replaceAll('"', "&quot;")
      .replaceAll("'", "&#039;");
  }

  function resetSlots(message = "") {
    slotsEl.innerHTML = message ? `<div class="hint">${message}</div>` : "";
    startTimeEl.value = "";
    endTimeEl.value = "";
    submitBtn.disabled = true;
  }

  function clearAcademicSelection() {
    instructorIdEl.value = "";
    instructorResults.innerHTML = "";
    if (subjectEl) subjectEl.value = "";
    if (sectionEl) sectionEl.innerHTML = `<option value="">-- Select Section --</option>`;
  }

  function renderPeopleResults(list, resultsEl, onClick) {
    resultsEl.innerHTML = "";
    if (!Array.isArray(list) || list.length === 0) {
      resultsEl.innerHTML = `<div class="search-item"><div class="search-info"><div class="search-name">No results found</div></div></div>`;
      return;
    }

    list.forEach(item => {
      const fullName = item.full_name || item.name_only || "ConsultLink User";
      const sub = [item.department, item.position, item.email].filter(Boolean).join(" • ");
      const avatar = item.avatar_url || "/ConsultLink/assets/img/default_avatar.png";

      const div = document.createElement("div");
      div.className = "search-item";
      div.innerHTML = `
        <img class="search-avatar" src="${escapeHtml(avatar)}" alt="Avatar">
        <div class="search-info">
          <div class="search-name">${escapeHtml(fullName)}</div>
          <div class="search-sub">${escapeHtml(sub)}</div>
        </div>
      `;
      div.addEventListener("click", () => onClick(item, fullName));
      resultsEl.appendChild(div);
    });
  }

  async function loadSlots() {
    const bookingDate = dateEl.value;
    const personId = instructorIdEl.value;

    resetSlots("Loading slots...");

    if (!personId || !bookingDate) {
      resetSlots("Select instructor and date first.");
      return;
    }

    const url = `/ConsultLink/handlers/get_booking_slots.php?instructor_id=${encodeURIComponent(personId)}&booking_date=${encodeURIComponent(bookingDate)}`;

    try {
      const res = await fetch(url, { credentials: "same-origin" });
      const data = await res.json();

      if (!data.success) {
        resetSlots(data.error || "Failed to load slots.");
        return;
      }

      if (!Array.isArray(data.slots) || data.slots.length === 0) {
        resetSlots("No available slots for this date.");
        return;
      }

      slotsEl.innerHTML = "";
      data.slots.forEach(slot => {
        const btn = document.createElement("button");
        btn.type = "button";
        btn.className = "slot-btn";
        btn.textContent = slot.label ?? `${slot.start_time} - ${slot.end_time}`;
        btn.addEventListener("click", () => {
          document.querySelectorAll(".slot-btn.selected").forEach(b => b.classList.remove("selected"));
          btn.classList.add("selected");
          startTimeEl.value = slot.start_time || "";
          endTimeEl.value = slot.end_time || "";
          submitBtn.disabled = false;
        });
        slotsEl.appendChild(btn);
      });
    } catch (err) {
      console.error(err);
      resetSlots("Server error while loading slots.");
    }
  }

  async function searchInstructors() {
    const q = instructorSearch.value.trim();
    instructorIdEl.value = "";
    if (q.length < 2) {
      instructorResults.innerHTML = "";
      return;
    }

    try {
      const res = await fetch(`/ConsultLink/handlers/instructor.php?q=${encodeURIComponent(q)}`, { credentials: "same-origin" });
      const payload = await res.json();
      renderPeopleResults(payload.data || payload, instructorResults, (item, fullName) => {
        instructorSearch.value = fullName;
        instructorIdEl.value = item.id;
        instructorIdEl.dispatchEvent(new Event("change"));
        instructorResults.innerHTML = "";
        loadSlots();
      });
    } catch (err) {
      console.error(err);
      instructorResults.innerHTML = "";
    }
  }

  instructorSearch?.addEventListener("input", () => {
    if (instructorTimer) clearTimeout(instructorTimer);
    instructorTimer = setTimeout(searchInstructors, 250);
  });

  instructorIdEl?.addEventListener("change", loadSlots);
  dateEl?.addEventListener("change", loadSlots);

  formEl?.addEventListener("submit", async (e) => {
    e.preventDefault();

    if (!dateEl.value) {
      showMsg("Please select a date.", "error");
      return;
    }

    if (!startTimeEl.value || !endTimeEl.value) {
      showMsg("Please select a slot first.", "error");
      return;
    }

    if (!instructorIdEl.value) {
      showMsg("Please select an instructor.", "error");
      return;
    }

    if (!subjectEl.value) {
      showMsg("Please select a subject.", "error");
      return;
    }

    if (sectionEl && sectionEl.options.length > 1 && !sectionEl.value) {
      showMsg("Please select a section.", "error");
      return;
    }

    submitBtn.disabled = true;
    msgEl.textContent = "Sending booking request...";
    msgEl.className = "msg info";

    const payload = {
      instructor_id: instructorIdEl.value,
      subject_id: subjectEl.value,
      booking_date: dateEl.value,
      section_id: sectionEl ? sectionEl.value : "",
      start_time: startTimeEl.value,
      end_time: endTimeEl.value,
      note: noteEl.value
    };

    try {
      const res = await fetch("/ConsultLink/handlers/create_booking.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "same-origin",
        body: JSON.stringify(payload)
      });
      const data = await res.json();

      if (data.success) {
        showMsg(data.message || "Booking request sent successfully ✅", "success");
        formEl.reset();
        clearAcademicSelection();
        resetSlots("Select instructor and date first.");
      } else {
        showMsg(data.error || "Booking failed.", "error");
        submitBtn.disabled = false;
      }
    } catch (err) {
      console.error(err);
      showMsg("Server error. Please try again.", "error");
      submitBtn.disabled = false;
    }
  });

  resetSlots("Select instructor and date first.");
});