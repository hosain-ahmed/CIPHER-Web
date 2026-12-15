function formatAmount(value) {
    const number = Number(value) || 0;

    if (number > 0) {
        return "+" + number;
    }

    return String(number);
}

function getFiltered() {
    const search = $("search").value.trim().toLowerCase();
    const event = $("event").value;

    return CIPHER_DATA.logs.filter(function (entry) {
        const matchesSearch =
            !search ||
            entry.event.toLowerCase().includes(search) ||
            entry.details.toLowerCase().includes(search);
        const matchesEvent = event === "All" || entry.event === event;

        return matchesSearch && matchesEvent;
    });
}

function renderRows() {
    const entries = getFiltered();

    if (entries.length === 0) {
        const message = CIPHER_DATA.logs.length ? "No activity matches these filters." : "No activity yet.";
        $("logRows").innerHTML = `<tr><td colspan="6" class="muted">${message}</td></tr>`;
        return;
    }

    $("logRows").innerHTML = entries.map(function (entry) {
        return `
            <tr>
                <td>${escapeHtml(formatTime(entry.time))}</td>
                <td>${escapeHtml(entry.agent)}</td>
                <td>${escapeHtml(entry.event)}</td>
                <td>${escapeHtml(entry.details)}</td>
                <td>${escapeHtml(formatAmount(entry.xp))}</td>
                <td>${escapeHtml(formatAmount(entry.coins))}</td>
            </tr>`;
    }).join("");
}

function wireEvents() {
    $("search").addEventListener("input", renderRows);
    $("event").addEventListener("change", renderRows);

    $("clearFilter").addEventListener("click", function () {
        $("search").value = "";
        $("event").value = "All";
        renderRows();
    });
}

wireEvents();
renderRows();
