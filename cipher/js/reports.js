const search = document.getElementById("search");
const eventFilter = document.getElementById("event");
const rows = document.querySelectorAll("tbody tr");

function filterRows() {
    const text = search.value.trim().toLowerCase();
    let matches = 0;
    for (const row of rows) {
        const cells = row.querySelectorAll(".searchable");
        if (cells.length === 0) {
            continue;
        }
        let matchesText = false;
        for (const cell of cells) {
            if (cell.textContent.toLowerCase().includes(text)) {
                matchesText = true;
            }
        }
        const matchesEvent = !eventFilter || !eventFilter.value || cells[0].textContent === eventFilter.value;
        row.hidden = !matchesText || !matchesEvent;
        if (!row.hidden) {
            matches++;
        }
    }
    document.getElementById("noMatches").hidden = matches > 0 || !document.querySelector(".searchable");
}

search.addEventListener("input", filterRows);
if (eventFilter) {
    eventFilter.addEventListener("change", filterRows);
}
document.getElementById("clearFilter").addEventListener("click", function () {
    search.value = "";
    if (eventFilter) {
        eventFilter.value = "";
    }
    filterRows();
});
