document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("loginForm");
  const alertBox = document.getElementById("alert");
  const togglePw = document.getElementById("togglePw");
  const pw = document.getElementById("pw");
  const btn = document.getElementById("btn");

  console.log("login.js loaded");
  console.log("form exists?", !!form);

  function showAlert(type, msg) {
    if (!alertBox) return;
    alertBox.className = "alert " + type;
    alertBox.textContent = msg;
    alertBox.style.display = "block";
  }

  if (togglePw && pw) {
    togglePw.addEventListener("click", () => {
      const hidden = pw.type === "password";
      pw.type = hidden ? "text" : "password";
      togglePw.textContent = hidden ? "Hide" : "Show";
    });
  }

  if (!form) {
    console.error("Missing #loginForm in HTML");
    return;
  }

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    console.log("submit fired ✅");

    showAlert("", ""); // clear
    if (alertBox) alertBox.style.display = "none";

    if (btn) btn.disabled = true;

    try {
      const fd = new FormData(form);

      const res = await fetch("/ConsultLink/handlers/unified-login.php", {
        method: "POST",
        body: fd
      });

      const text = await res.text();
      console.log("raw response:", text);

      let data;
      try {
        data = JSON.parse(text);
      } catch {
        showAlert("error", "Handler did not return JSON. Check PHP errors / wrong path.");
        if (btn) btn.disabled = false;
        return;
      }

      if (!data.success) {
        showAlert("error", data.error || "Login failed.");
        if (btn) btn.disabled = false;
        return;
      }

      showAlert("success", data.message || "Logged in!");
      window.location.href = data.redirect;

    } catch (err) {
      console.error(err);
      showAlert("error", "Request failed. Check Network tab for 404/500.");
      if (btn) btn.disabled = false;
    }
  });
});
