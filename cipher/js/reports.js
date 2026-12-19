const search = document.getElementById("search");
const filter = document.querySelector(".filters select");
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
        const matchesFilter = !filter || !filter.value || row.querySelector(".filter-value").textContent === filter.value;
        row.hidden = !matchesText || !matchesFilter;
        if (!row.hidden) {
            matches++;
        }
    }
    document.getElementById("noMatches").hidden = matches > 0 || !document.querySelector(".searchable");
}

search.addEventListener("input", filterRows);
if (filter) {
    filter.addEventListener("change", filterRows);
}
document.getElementById("clearFilter").addEventListener("click", function () {
    search.value = "";
    if (filter) {
        filter.value = "";
    }
    filterRows();
});
