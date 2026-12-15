const PAGE_SIZE = 8;

let currentPage = 1;

function isSolved(mission) {
  return previewSolves.includes(mission);
}

function getFiltered() {
  const search = $("fSearch").value.trim().toLowerCase();
  const category = $("fCategory").value;
  const difficulty = $("fDifficulty").value;
  const status = $("fStatus").value;

  return CIPHER_DATA.missions.filter(function (mission) {
    const matchesSearch =
      !search ||
      mission.title.toLowerCase().includes(search) ||
      mission.id.toLowerCase().includes(search);

    const matchesCategory = !category || mission.category === category;
    const matchesDifficulty = !difficulty || mission.difficulty === difficulty;
    const matchesStatus = !status || (status === "solved") === isSolved(mission);

    return matchesSearch && matchesCategory && matchesDifficulty && matchesStatus;
  });
}

function renderStats() {
  const solvedCount = CIPHER_DATA.missions.filter(isSolved).length;

  $("agentStats").innerHTML =
    `<span>AGENT : <b>${escapeHtml(previewAgent.codename)}</b></span>` +
    `<span>XP: ${escapeHtml(previewAgent.xp)}</span>` +
    `<span>COINS: ${escapeHtml(previewAgent.coins)}</span>` +
    `<span>SOLVED: <b>${solvedCount} / ${CIPHER_DATA.missions.length}</b></span>`;
}

function renderRows() {
  const list = getFiltered();
  const pages = Math.max(1, Math.ceil(list.length / PAGE_SIZE));

  if (currentPage > pages) {
    currentPage = pages;
  }

  const start = (currentPage - 1) * PAGE_SIZE;
  const visibleMissions = list.slice(start, start + PAGE_SIZE);

  if (visibleMissions.length === 0) {
    $("missionRows").innerHTML =
      '<tr><td colspan="7" class="muted">No missions match these filters.</td></tr>';
  } else {
    $("missionRows").innerHTML = visibleMissions.map(function (mission) {
      const solved = isSolved(mission);
      const statusHtml = solved
        ? '<span class="status-solved">&#10003; SOLVED</span>'
        : `<a class="btn btn-solve" href="mission.html?id=${encodeURIComponent(mission.id)}">Solve &rarr;</a>`;

      return `
        <tr>
          <td class="mono"><a href="mission.html?id=${encodeURIComponent(mission.id)}">${escapeHtml(mission.id)}</a></td>
          <td>
            <a class="title-link" href="mission.html?id=${encodeURIComponent(mission.id)}">${escapeHtml(mission.title)}</a>
            <span class="secondary-text mono">${escapeHtml(mission.subtitle)}</span>
          </td>
          <td>${escapeHtml(mission.category)}</td>
          <td><span class="badge badge-${escapeHtml(mission.difficulty.toLowerCase())}">${escapeHtml(mission.difficulty.toUpperCase())}</span></td>
          <td class="num">${escapeHtml(mission.xp)}</td>
          <td class="num text-negative">${escapeHtml(mission.coins)}</td>
          <td>${statusHtml}</td>
        </tr>`;
    }).join("");
  }

  if (list.length === 0) {
    $("showing").textContent = "Showing 0 missions";
  } else {
    $("showing").textContent =
      `Showing ${start + 1}-${start + visibleMissions.length} of ${list.length} missions`;
  }

  renderPagination(currentPage, pages);
}

function fillCategoryDropdown() {
  const categories = new Set(CIPHER_DATA.missions.map(mission => mission.category));
  for (const category of [...categories].sort()) {
    $("fCategory").add(new Option(category, category));
  }
}

function wireEvents() {
  const filterIds = ["fSearch", "fCategory", "fDifficulty", "fStatus"];

  filterIds.forEach(function (id) {
    $(id).addEventListener("input", function () {
      currentPage = 1;
      renderRows();
    });
  });

  onPageChange(function (page) {
    currentPage = page;
    renderRows();
  });

  $("btnReset").addEventListener("click", function () {
    filterIds.forEach(function (id) {
      $(id).value = "";
    });
    currentPage = 1;
    renderRows();
  });
}

fillCategoryDropdown();
renderStats();
renderRows();
wireEvents();
