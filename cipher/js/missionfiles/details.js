const hintButton = document.getElementById("btnHint");
if (hintButton) {
  const hint = document.getElementById("mHint");
  hintButton.addEventListener("click", function () {
    hint.hidden = !hint.hidden;
    hintButton.setAttribute("aria-expanded", String(!hint.hidden));
    if (hint.hidden) {
      hintButton.textContent = "Show hint";
    } else {
      hintButton.textContent = "Hide hint";
    }
  });
}
