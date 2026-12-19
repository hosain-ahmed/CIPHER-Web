const pageSize = 8;
const missionRows = document.querySelectorAll("#missionRows tr[data-status]");

function showMissions(page) {
  const search = $("fSearch").value.trim().toLowerCase();
  const category = $("fCategory").value;
  const difficulty = $("fDifficulty").value;
  let status = "";
  if ($("fStatus")) {
    status = $("fStatus").value;
  }

  const start = (page - 1) * pageSize;
  let count = 0;
  for (const row of missionRows) {
    const code = row.cells[0].textContent.toLowerCase();
    const title = row.querySelector(".title-link").textContent.toLowerCase();
    row.hidden = true;
    if (!code.includes(search) && !title.includes(search)) {
      continue;
    }
    if (category && row.cells[2].textContent !== category) {
      continue;
    }
    if (difficulty && row.dataset.difficulty !== difficulty) {
      continue;
    }
    if (status && row.dataset.status !== status) {
      continue;
    }
    if (count >= start && count < start + pageSize) {
      row.hidden = false;
    }
    count++;
  }

  $("noMatches").hidden = count > 0 || missionRows.length === 0;
  if (count === 0) {
    setText("showing", "Showing 0 missions");
  } else {
    const end = Math.min(start + pageSize, count);
    setText("showing", `Showing ${start + 1}-${end} of ${count} missions`);
  }
  renderPagination(page, Math.max(1, Math.ceil(count / pageSize)));
}

const filters = document.querySelectorAll(".filters input, .filters select");
for (const filter of filters) {
  filter.addEventListener("input", function () {
    showMissions(1);
  });
}
$("btnReset").addEventListener("click", function () {
  for (const filter of filters) {
    filter.value = "";
  }
  showMissions(1);
});
onPageChange(showMissions);
showMissions(1);
