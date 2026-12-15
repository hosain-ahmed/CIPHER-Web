const PAGE_SIZE = 5;

let currentPage = 1;
let activeTab = "browse";

function getFiltered() {
  const search = $("fSearch").value.trim().toLowerCase();
  const status = $("fStatus").value;

  return CIPHER_DATA.bounties.filter(function (bounty) {
    const matchesTab =
      activeTab === "browse" || bounty.postedBy === previewAgent.codename;
    const matchesSearch =
      !search ||
      bounty.title.toLowerCase().includes(search) ||
      bounty.postedBy.toLowerCase().includes(search);
    const matchesStatus = !status || bounty.status === status;

    return matchesTab && matchesSearch && matchesStatus;
  });
}

function renderRows() {
  const list = getFiltered();
  const pages = Math.max(1, Math.ceil(list.length / PAGE_SIZE));

  if (currentPage > pages) {
    currentPage = pages;
  }

  const start = (currentPage - 1) * PAGE_SIZE;
  const visibleBounties = list.slice(start, start + PAGE_SIZE);

  if (visibleBounties.length === 0) {
    const emptyMessage = activeTab === "mine"
      ? "You haven't posted any bounties yet."
      : "No bounties match these filters.";
    $("bountyRows").innerHTML =
      `<tr><td colspan="5" class="muted">${emptyMessage}</td></tr>`;
  } else {
    $("bountyRows").innerHTML = visibleBounties.map(function (bounty) {
      const claimed = bounty.status === "claimed";
      const rowClass = claimed ? "is-claimed" : "";
      const statusClass = claimed ? "bstatus-claimed" : "bstatus-open";
      const statusText = claimed ? "Claimed" : "Open";

      return `
        <tr class="${rowClass}">
          <td class="item-name">${escapeHtml(bounty.title)}</td>
          <td class="mono muted">${escapeHtml(bounty.postedBy)}</td>
          <td class="mono reward">${escapeHtml(bounty.reward)} Coins</td>
          <td><span class="bstatus ${statusClass}">${statusText}</span></td>
          <td class="num"><a class="view-link" href="bounty.html?id=${encodeURIComponent(bounty.id)}">View bounty</a></td>
        </tr>`;
    }).join("");
  }

  if (list.length === 0) {
    $("showing").textContent = "Showing 0 bounties";
  } else {
    $("showing").innerHTML =
      `Showing <strong>${start + 1}-${start + visibleBounties.length}</strong> of <strong>${list.length}</strong> bounties`;
  }

  renderPagination(currentPage, pages);
}

function wireEvents() {
  $("tabs").addEventListener("click", function (event) {
    const button = event.target.closest("button[data-tab]");

    if (!button) {
      return;
    }

    activeTab = button.dataset.tab;
    currentPage = 1;

    document.querySelectorAll("#tabs button").forEach(function (tabButton) {
      tabButton.classList.toggle("active", tabButton === button);
    });

    renderRows();
  });

  const filterIds = ["fSearch", "fStatus"];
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
}

renderRows();
wireEvents();
