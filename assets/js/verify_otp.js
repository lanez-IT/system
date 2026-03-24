const form = document.getElementById("otpForm");
const msg = document.getElementById("msg");
const pinBoxes = document.querySelectorAll(".pin-box");
const hiddenOtp = document.getElementById("otp");

function show(text, ok){
  msg.style.display = "block";
  msg.className = "msg " + (ok ? "ok" : "err");
  msg.textContent = text;
}

form.addEventListener("submit", async (e) => {
  e.preventDefault();

  const payload = {
    email: document.getElementById("email").value.trim(),
    otp: document.getElementById("otp").value.trim()
  };

  const res = await fetch("/ConsultLink/handlers/verify_otp.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    credentials: "same-origin",
    body: JSON.stringify(payload)
  });

  const data = await res.json();

  if (data.success) {
    show(data.message || "Verified ✅", true);
    setTimeout(() => window.location.href = "/ConsultLink/pages/login.php", 1200);
  } else {
    show(data.error || "Verification failed.", false);
  }
});

pinBoxes.forEach((box, index) => {

  box.addEventListener("input", (e) => {
    box.value = box.value.replace(/[^0-9]/g, ""); // only digits
    if (box.value && index < pinBoxes.length - 1) {
      pinBoxes[index + 1].focus();
    }

    updateOTP();
  });

  box.addEventListener("keydown", (e) => {
    if (e.key === "Backspace" && !box.value && index > 0) {
      pinBoxes[index - 1].focus();
    }
  });

});

function updateOTP() {
  let otp = "";
  pinBoxes.forEach(b => otp += b.value);
  hiddenOtp.value = otp;
}