function filterAgents() {
    const search = $("search").value.trim().toLowerCase();
    const role = $("role")?.value || "All";
    const rows = document.querySelectorAll("tr[data-codename]");
    let matches = 0;
    rows.forEach(function (row) {
        const matchesName = row.dataset.codename.toLowerCase().includes(search);
        const matchesRole = role === "All" || row.cells[2].textContent === role;
        const visible = matchesName && matchesRole;
        row.style.display = visible ? "" : "none";
        if (visible) matches++;
    });
    $("noMatches").hidden = matches > 0 || rows.length === 0;
}

function renderAgents() {
    const users = CIPHER_DATA.users;

    if (users.length === 0) {
        $("agentRows").innerHTML =
            '<tr><td colspan="5" class="muted">No agents found.</td></tr>';
        return;
    }

    $("agentRows").innerHTML = users.map(function (user) {
        const role = user.role === "admin" ? "Admin" : "Agent";
        const status = user.status || "Active";
        const actionButtons = '<button class="btn" disabled>Manage (preview)</button>';

        return `
            <tr data-codename="${escapeHtml(user.codename)}">
                <td>${escapeHtml(user.codename)}</td>
                <td>${escapeHtml(user.email)}</td>
                <td>${role}</td>
                <td>${status}</td>
                <td>${actionButtons}</td>
            </tr>`;
    }).join("");
}

function getTier(xp) {
    if (xp >= 2400) return "Master";
    if (xp >= 1800) return "Specialist";
    if (xp >= 400) return "Candidate";
    if (xp >= 300) return "Pupil";
    return "Newbie";
}

function isToday(value) {
    const date = new Date(value);
    const today = new Date();

    return date.getFullYear() === today.getFullYear() &&
        date.getMonth() === today.getMonth() &&
        date.getDate() === today.getDate();
}

function renderDashboard() {
    const users = CIPHER_DATA.users;
    const missions = CIPHER_DATA.missions;
    const logs = CIPHER_DATA.logs;

    $("totalAgents").textContent = users.length;
    $("totalMissions").textContent = missions.length;

    const solvedToday = logs.filter(function (entry) {
        return entry.event === "Mission Solved" && isToday(entry.time);
    });
    $("solvedToday").textContent = solvedToday.length;

    const recent = logs.slice(0, 5);

    if (recent.length === 0) {
        $("recentActivity").innerHTML =
            '<tr><td colspan="3" class="muted">No activity yet.</td></tr>';
    } else {
        $("recentActivity").innerHTML = recent.map(function (entry) {
            return `
                <tr>
                    <td>${escapeHtml(formatTime(entry.time))}</td>
                    <td>${escapeHtml(entry.agent)}</td>
                    <td>${escapeHtml(entry.event + ": " + entry.details)}</td>
                </tr>`;
        }).join("");
    }

    const topUsers = rankedUsers.slice(0, 3);

    if (topUsers.length === 0) {
        $("topAgents").innerHTML =
            '<tr><td colspan="3" class="muted">No agents yet.</td></tr>';
    } else {
        $("topAgents").innerHTML = topUsers.map(function (user, index) {
            return `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHtml(user.codename)}</td>
                    <td>${escapeHtml(user.xp || 0)}</td>
                </tr>`;
        }).join("");
    }
}

function renderLeaderboard() {
    const sorted = rankedUsers;
    $("leaderboardAgentCount").textContent = sorted.length;
    const minimumXp = sorted.length ? sorted[sorted.length - 1].xp : 0;
    $("leaderboardMinXp").textContent = minimumXp + " XP";

    if (sorted.length === 0) {
        $("leaderboardRows").innerHTML =
            '<tr><td colspan="5" class="muted">No agents yet.</td></tr>';
        return;
    }

    $("leaderboardRows").innerHTML = sorted.map(function (user, index) {
        return `
            <tr data-codename="${escapeHtml(user.codename)}">
                <td>${index + 1}</td>
                <td>${escapeHtml(user.codename)}</td>
                <td>${escapeHtml(getTier(user.xp || 0))}</td>
                <td>${escapeHtml(user.xp || 0)}</td>
                <td>${user === previewAgent ? previewSolves.length : escapeHtml(user.solved ?? "—")}</td>
            </tr>`;
    }).join("");
}

if ($("agents")) renderAgents();
if ($("totalAgents")) renderDashboard();
if ($("leaderboard")) renderLeaderboard();

$("search")?.addEventListener("input", filterAgents);
$("role")?.addEventListener("change", filterAgents);
