document.addEventListener("DOMContentLoaded", () => {
  const profileBtn = document.getElementById("profileBtn");
  const profileMenu = document.getElementById("profileMenu");
  const notifBtn = document.getElementById("notifBtn");
  const notifMenu = document.getElementById("notifMenu");
  const notifDot = document.getElementById("notifDot");
  const notifList = document.getElementById("notifList");

  function closeMenus() {
    profileMenu?.classList.remove("open");
    notifMenu?.classList.remove("open");
  }

  function escapeHtml(value) {
    return String(value ?? "").replace(/[&<>"']/g, (m) => ({
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#039;",
    }[m]));
  }

  function renderNotifState(unread) {
    notifDot?.classList.toggle("hidden", Number(unread || 0) <= 0);
  }

  async function loadNotifications(markRead = false) {
    if (!notifList) return;
    try {
      const action = markRead ? '?action=mark_read' : '';
      const res = await fetch(`/ConsultLink/handlers/get_notifications.php${action}`, { credentials: 'same-origin' });
      const data = await res.json();
      const items = Array.isArray(data.notifications) ? data.notifications : [];
      renderNotifState(data.unread_count || 0);
      notifList.innerHTML = items.length ? items.map((n) => `
        <a class="notif-item" href="${escapeHtml(n.link_url || '#')}">
          <strong>${escapeHtml(n.title || 'Notification')}</strong>
          <span>${escapeHtml(n.message || '')}</span>
        </a>
      `).join("") : '<div class="notif-empty">No notifications yet.</div>';
    } catch (e) {
      notifList.innerHTML = '<div class="notif-empty">No notifications yet.</div>';
    }
  }

  profileBtn?.addEventListener("click", (e) => {
    e.stopPropagation();
    profileMenu?.classList.toggle("open");
    notifMenu?.classList.remove("open");
  });

  notifBtn?.addEventListener("click", async (e) => {
    e.stopPropagation();
    const willOpen = !notifMenu?.classList.contains("open");
    notifMenu?.classList.toggle("open");
    profileMenu?.classList.remove("open");
    if (willOpen) await loadNotifications(true);
  });

  document.addEventListener("click", closeMenus);
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeMenus();
  });

  loadNotifications(false);
  setInterval(() => {
    if (document.hidden) return;
    loadNotifications(false);
  }, 15000);
});
