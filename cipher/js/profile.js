const profileForm = $("profileForm");
const profileName = $("profileName");
const profileEmail = $("profileEmail");
const profileSaveMsg = $("profileSaveMsg");
const passwordForm = $("passwordForm");
const currentPassword = $("currentPassword");
const newPassword = $("newPassword");
const confirmNewPassword = $("confirmNewPassword");
const passwordMsg = $("passwordMsg");

function showMessage(element, message, ok) {
  element.textContent = message;
  element.style.display = "block";
  element.style.color = ok ? "#16a34a" : "#b91c1c";
}

profileForm.addEventListener("submit", function (event) {
  event.preventDefault();
  const fullName = profileName.value.trim();
  const email = profileEmail.value.trim();
  if (!fullName || !email) {
    showMessage(profileSaveMsg, "Fill in both profile fields.", false);
    return;
  }
  showMessage(profileSaveMsg, "Preview only. Changes are not saved.", true);
});

passwordForm.addEventListener("submit", function (event) {
  event.preventDefault();
  const current = currentPassword.value.trim();
  const next = newPassword.value;
  if (!current) {
    showMessage(passwordMsg, "Enter your current password.", false);
    return;
  }
  if (next.length < 8 || !/\d/.test(next)) {
    showMessage(passwordMsg, "Needs 8+ characters and at least 1 digit.", false);
    return;
  }
  if (next !== confirmNewPassword.value) {
    showMessage(passwordMsg, "New passwords do not match.", false);
    return;
  }
  showMessage(passwordMsg, "Preview only. Passwords are not changed.", true);
});

function renderProfile() {
  profileName.value = previewAgent.fullName;
  profileEmail.value = previewAgent.email;
  const missions = CIPHER_DATA.missions;
  const solvedMissions = previewSolves;
  const mine = CIPHER_DATA.bounties.filter(function (bounty) {
    return bounty.postedBy === previewAgent.codename;
  }).length;
  $("profileCardName").textContent = previewAgent.codename;
  $("statRank").textContent = "#" + (rankedUsers.indexOf(previewAgent) + 1);
  $("statXp").textContent = previewAgent.xp;
  $("statCoins").textContent = previewAgent.coins;
  $("statSolved").textContent = solvedMissions.length + " / " + missions.length;
  $("statBounties").textContent = mine;
  $("solvedCountLabel").textContent =
    solvedMissions.length + (solvedMissions.length === 1 ? " Solve" : " Solves");

  const recent = $("recentSolved");
  recent.innerHTML = solvedMissions.length
    ? solvedMissions.slice(0, 3).map(function (mission) {
        return `<div class="mission-row">
          <div>
            <strong>${escapeHtml(mission.id)}: ${escapeHtml(mission.title)}</strong><br>
            <small class="muted">Domain: ${escapeHtml(mission.category)}</small>
          </div>
          <span class="badge-green">+${escapeHtml(mission.xp)} XP</span>
        </div>`;
      }).join("")
    : '<p class="muted">No solved missions yet. Solve a mission and it will appear here.</p>';
}

renderProfile();
