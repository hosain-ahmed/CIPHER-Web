
const $ = id => document.getElementById(id);

function escapeHtml(value) {
  const entities = { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" };
  return String(value).replace(/[&<>"']/g, character => entities[character]);
}

function formatTime(value) {
  const date = new Date(value);
  return Number.isNaN(date.getTime()) ? value : date.toLocaleString();
}

function setText(id, value) {
  const element = $(id);
  if (element) element.textContent = value;
}

function showAlert(id, message, type = "info") {
  const box = $(id);
  box.className = "alert alert-" + type;
  box.textContent = message;
  box.hidden = false;
}

function renderPagination(page, pages) {
  const pagination = $("pagination");
  pagination.replaceChildren();

  function addButton(label, target) {
    const button = document.createElement("button");
    button.type = "button";
    button.textContent = label;
    button.dataset.page = target;
    button.disabled = target < 1 || target > pages;
    if (target === page) {
      button.className = "active";
      button.setAttribute("aria-current", "page");
    }
    pagination.append(button);
  }

  addButton("Prev", page - 1);
  for (let number = 1; number <= pages; number++) {
    addButton(number, number);
  }
  addButton("Next", page + 1);
}

function onPageChange(callback) {
  $("pagination").addEventListener("click", function (event) {
    const button = event.target.closest("button[data-page]");
    if (button && !button.disabled) callback(Number(button.dataset.page));
  });
}

if (typeof previewAgent !== "undefined") {
  setText("navAgent", previewAgent.codename);
  setText("navCoins", previewAgent.coins + " Coins");
  setText("balance", previewAgent.coins + " Coins");
}
