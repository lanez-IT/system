const searchInput = document.getElementById("searchInput");
const cards = document.getElementById("cards");
const emptyState = document.getElementById("emptyState");

const profileBtn = document.getElementById("profileBtn");
const profileMenu = document.getElementById("profileMenu");

const notifBtn = document.getElementById("notifBtn");
const notifMenu = document.getElementById("notifMenu");
const notifList = document.getElementById("notifList");
const notifDot = document.getElementById("notifDot");

function debounce(fn, delay = 250) {
  let t;
  return (...args) => {
    clearTimeout(t);
    t = setTimeout(() => fn(...args), delay);
  };
}

function initials(name = "") {
  const parts = name.trim().split(/\s+/).slice(0, 2);
  return parts.map(p => p[0]?.toUpperCase()).join("");
}

function escapeHtml(s) {
  return String(s ?? "").replace(/[&<>"']/g, m => ({
    "&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#039;"
  }[m]));
}

function renderNotifState(unread) {
  if (!notifDot) return;
  notifDot.classList.toggle('hidden', Number(unread || 0) <= 0);
}

async function loadNotifications(markRead = false) {
  try {
    const action = markRead ? '?action=mark_read' : '';
    const res = await fetch(`/ConsultLink/handlers/get_notifications.php${action}`, { credentials: 'same-origin' });
    const data = await res.json();
    const items = Array.isArray(data.notifications) ? data.notifications : [];
    renderNotifState(data.unread_count || 0);
    if (notifList) {
      notifList.innerHTML = items.length ? items.map(n => `
        <a class="notif-item" href="${escapeHtml(n.link_url || '/ConsultLink/public/student/stu_my_bookings.php')}">
          <b>${escapeHtml(n.title)}</b>
          <div>${escapeHtml(n.message || '')}</div>
        </a>
      `).join('') : '<div class="notif-empty">No notifications yet.</div>';
    }
  } catch (e) {
    if (notifList) notifList.innerHTML = '<div class="notif-empty">No notifications yet.</div>';
  }
}

function renderCards(list) {
  cards.innerHTML = "";
  emptyState.classList.toggle("hidden", list.length !== 0);

  list.forEach(ins => {
    const div = document.createElement("div");
    div.className = "card";

    const avatar = document.createElement("div");
    avatar.className = "avatar";

    if (ins.avatar_url) {
      const img = document.createElement("img");
      img.src = ins.avatar_url;
      img.alt = ins.full_name || "Instructor";
      img.onerror = () => { avatar.textContent = initials(ins.full_name || "I"); };
      avatar.appendChild(img);
    } else {
      avatar.textContent = initials(ins.full_name || "I");
    }

    const body = document.createElement("div");
    body.style.flex = "1";

    body.innerHTML = `
      <h3>${escapeHtml(ins.full_name || "")}</h3>
      <div class="meta">${escapeHtml(ins.department || "")}</div>

      <div class="card-actions">
        <button class="btn small" type="button"
          data-open-schedule="1"
          data-ins-id="${ins.id}"
          data-ins-name="${escapeHtml(ins.full_name)}"
          data-ins-dept="${escapeHtml(ins.department || '')}">
            View Schedule
        </button>
      </div>
    `;

    div.appendChild(avatar);
    div.appendChild(body);
    cards.appendChild(div);
  });
}

async function loadSchedule(instructorId, instructorName, instructorDept = "") {
  const modal = document.getElementById("scheduleModal");
  const backdrop = document.getElementById("modalBackdrop");
  const body = document.getElementById("scheduleBody");
  const nameEl = document.getElementById("modalName");
  const deptEl = document.getElementById("modalDept");

  if (!modal || !backdrop || !body) {
    console.error("Schedule modal elements missing.");
    return;
  }

  if (nameEl) nameEl.textContent = instructorName || "Instructor";
  if (deptEl) deptEl.textContent = instructorDept || "";

  body.innerHTML = `<div class="muted">Loading schedule…</div>`;
  modal.classList.remove("hidden");
  backdrop.classList.remove("hidden");

  try {
    const res = await fetch(`/ConsultLink/handlers/ajax_get_instructor_schedule_dates.php?id=${encodeURIComponent(instructorId)}`);
    const dates = await res.json();

    if (!Array.isArray(dates) || dates.length === 0) {
      body.innerHTML = `<div class="muted">No schedule available.</div>`;
      return;
    }

    const availability = new Map();

    await Promise.all(
      dates.map(async (d) => {
        const date = d.booking_date;
        if (!date) return;

        try {
          const r = await fetch(
            `/ConsultLink/handlers/get_booking_slots.php?instructor_id=${encodeURIComponent(instructorId)}&booking_date=${encodeURIComponent(date)}`,
            { credentials: "same-origin" }
          );

          const txt = await r.text();
          let j;
          try { j = JSON.parse(txt); } catch { j = null; }

          const slots = (j && j.success && Array.isArray(j.slots)) ? j.slots : [];
          availability.set(date, slots);
        } catch {
          availability.set(date, []);
        }
      })
    );

    let html = `<div class="sched-groups">`;

    dates.forEach((d) => {
      const date = d.booking_date;
      const slots = availability.get(date) || [];
      const count = slots.length;

      html += `
        <div class="sched-day">
          <div class="sched-day-head">
            <div>
              <div class="sched-date">${escapeHtml(date)}</div>
              <div class="sched-meta">
                ${escapeHtml(d.start_time)} - ${escapeHtml(d.end_time)}
                • ${Number(d.slot_minutes)} mins
              </div>
            </div>
            <div class="sched-count">${count} available</div>
          </div>

          <div class="slot-pills" data-date="${escapeHtml(date)}">
            ${count === 0
              ? `<div class="muted">No available slots.</div>`
              : slots.map(s => `
                  <button type="button" class="slot-pill"
                    data-start="${escapeHtml(s.start_time)}"
                    data-end="${escapeHtml(s.end_time)}"
                    data-label="${escapeHtml(s.label || (s.start_time + ' - ' + s.end_time))}">
                    ${escapeHtml(s.label || (s.start_time + " - " + s.end_time))}
                  </button>
                `).join("")
            }
          </div>

          <div class="sched-selected muted" id="selected-${escapeHtml(date)}"></div>
        </div>
      `;
    });

    html += `</div>`;
    body.innerHTML = html;

    body.querySelectorAll(".slot-pills").forEach((wrap) => {
      wrap.addEventListener("click", (e) => {
        const btn = e.target.closest(".slot-pill");
        if (!btn) return;

        wrap.querySelectorAll(".slot-pill.selected").forEach(x => x.classList.remove("selected"));
        btn.classList.add("selected");

        const date = wrap.dataset.date;
        const label = btn.dataset.label;
        const selectedEl = document.getElementById(`selected-${date}`);
        if (selectedEl) selectedEl.textContent = `Selected: ${label}`;
      });
    });

  } catch (err) {
    console.error(err);
    body.innerHTML = `<div class="muted">Failed to load schedule.</div>`;
  }
}

async function fetchInstructors(q = "") {
  const url = `/ConsultLink/handlers/instructor.php?q=${encodeURIComponent(q)}`;
  const res = await fetch(url);
  const text = await res.text();
  try { return JSON.parse(text); }
  catch { return []; }
}

profileBtn.addEventListener("click", (e) => {
  e.stopPropagation();
  profileMenu.classList.toggle("hidden");
  notifMenu.classList.add("hidden");
});

notifBtn.addEventListener("click", async (e) => {
  e.stopPropagation();
  const willOpen = notifMenu.classList.contains('hidden');
  notifMenu.classList.toggle("hidden");
  profileMenu.classList.add("hidden");
  if (willOpen) await loadNotifications(true);
});

document.addEventListener("click", () => {
  profileMenu.classList.add("hidden");
  notifMenu.classList.add("hidden");
});

const onSearch = debounce(async () => {
  const q = searchInput.value.trim();
  const list = await fetchInstructors(q);
  renderCards(Array.isArray(list) ? list : []);
}, 250);

searchInput.addEventListener("input", onSearch);

(async function init() {
  const list = await fetchInstructors("");
  renderCards(Array.isArray(list) ? list : []);
  await loadNotifications(false);
  setInterval(() => {
    if (document.hidden) return;
    loadNotifications(false);
  }, 15000);
})();

cards.addEventListener("click", (e) => {
  const schedBtn = e.target.closest("[data-open-schedule]");

  if (schedBtn) {
    loadSchedule(
      schedBtn.dataset.insId,
      schedBtn.dataset.insName,
      schedBtn.dataset.insDept || ""
    );
    return;
  }
});

(function () {
  const modal = document.getElementById("scheduleModal");
  const backdrop = document.getElementById("modalBackdrop");
  const closeBtn = document.getElementById("modalClose");

  function closeSchedule() {
    if (modal) modal.classList.add("hidden");
    if (backdrop) backdrop.classList.add("hidden");
  }

  if (closeBtn) closeBtn.addEventListener("click", closeSchedule);
  if (backdrop) backdrop.addEventListener("click", closeSchedule);
})();
