const passInput = document.getElementById("passInput");
const toggle = document.querySelector(".eye-icon");
const errorBox = document.getElementById("errorBox");

toggle.addEventListener("click", function () {
  if (passInput.type === "password") {
    passInput.type = "text";
  } else {
    passInput.type = "password";
  }
  toggle.setAttribute("aria-pressed", passInput.type === "text");
});

if (errorBox) {
  document.querySelector(".close-btn").addEventListener("click", function () {
    errorBox.hidden = true;
  });
}

