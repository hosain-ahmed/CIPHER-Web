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

const answerForm = document.getElementById("answerForm");
if (answerForm) {
  answerForm.addEventListener("submit", async function (event) {
    event.preventDefault();
    const button = answerForm.querySelector("button");
    const result = document.getElementById("result");
    button.disabled = true;
    result.hidden = true;
    result.className = "alert alert-error";
    try {
      const response = await fetch(answerForm.action, {
        method: "POST",
        body: new FormData(answerForm)
      });
      const data = await response.json();
      if (response.ok && (data.status === "solved" || data.status === "duplicate")) {
        answerForm.hidden = true;
        result.className = "alert alert-info status-solved";
      }
      result.textContent = data.message;
    } catch (error) {
      result.textContent = "Could not confirm the result. Reload the page before retrying.";
    } finally {
      button.disabled = false;
      result.hidden = false;
    }
  });
}
