const passInput = document.getElementById("passInput");
const toggle = document.querySelector(".eye-icon");
const errorBox = document.getElementById("errorBox");

toggle.addEventListener("click", function () {
  passInput.type = passInput.type === "password" ? "text" : "password";
  toggle.setAttribute("aria-pressed", passInput.type === "text");
});

document.querySelector(".close-btn").addEventListener("click", function () {
  errorBox.style.display = "none";
});

passInput.form.addEventListener("submit", function (event) {
  event.preventDefault();
  errorBox.style.display = "block";
});
