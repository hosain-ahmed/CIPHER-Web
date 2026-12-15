const params = new URLSearchParams(window.location.search);
const isBounty = params.get("type") === "bounty";
const editId = isBounty ? null : params.get("id");
const isEdit = editId !== null;
const listPage = isBounty ? "bounties.html" : "missions.html";

function applyType() {
  document.body.classList.toggle("theme-dark", isBounty);
  const section = isBounty ? "blackmarket.html" : "missions.html";
  const activeLink = document.querySelector(`.site-nav a[href="${section}"]`);
  activeLink.classList.add("active");
  activeLink.setAttribute("aria-current", "location");

  if (isBounty) {
    document.title = "Post Bounty | CIPHER";
    $("createTitle").textContent = "Post a bounty";
    $("createIntro").textContent = "Post a challenge and offer a coin reward to the agent who solves it.";
    $("btnSubmit").textContent = "Post bounty";
    $("backLink").textContent = "← Back to Bounties";
  } else {
    document.title = "Create Mission | CIPHER";
    $("createTitle").textContent = "Create a mission";
    $("createIntro").textContent = "Add a new challenge to the mission directory.";
    $("btnSubmit").textContent = "Create mission";
    $("backLink").textContent = "← Back to Missions";
  }

  $("backLink").href = listPage;
  $("cancelLink").href = listPage;

  if (isEdit) {
    document.title = "Edit Mission | CIPHER";
    $("createTitle").textContent = "Edit mission";
    $("createIntro").textContent = "Update the mission details and save your changes.";
    $("btnSubmit").textContent = "Save changes";
    $("fMissionId").readOnly = true;
  }

  document.querySelectorAll("[data-for]").forEach(function (group) {
    const active = group.dataset.for === (isBounty ? "bounty" : "mission");
    group.hidden = !active;

    group.querySelectorAll("input, select, textarea").forEach(function (field) {
      field.disabled = !active;
    });
  });
}

function validateMission() {
  const id = $("fMissionId").value.trim().toUpperCase();
  const title = $("fTitle").value.trim();
  const description = $("fDesc").value.trim();
  const xpValue = $("fXp").value.trim();
  const coinsValue = $("fCoins").value.trim();
  const xp = Number(xpValue);
  const coins = Number(coinsValue);
  const answer = $("fAnswer").value.trim();

  if (!id) {
    showAlert("createMsg", "Mission ID is required.", "error");
    return false;
  }

  if (!title) {
    showAlert("createMsg", "Title is required.", "error");
    return false;
  }

  if (!description) {
    showAlert("createMsg", "Description is required.", "error");
    return false;
  }

  if (!answer) {
    showAlert("createMsg", "Expected answer is required.", "error");
    return false;
  }

  if (!xpValue) {
    showAlert("createMsg", "XP is required.", "error");
    return false;
  }

  if (!coinsValue) {
    showAlert("createMsg", "Coins are required.", "error");
    return false;
  }

  if (!Number.isFinite(xp) || xp < 0) {
    showAlert("createMsg", "XP must be a non-negative number.", "error");
    return false;
  }

  if (!Number.isFinite(coins) || coins < 0) {
    showAlert("createMsg", "Coins must be a non-negative number.", "error");
    return false;
  }

  const duplicate = CIPHER_DATA.missions.some(function (mission) {
    const sameId = String(mission.id).toLowerCase() === id.toLowerCase();
    const isCurrentMission = isEdit && String(mission.id).toLowerCase() === String(editId).toLowerCase();
    return sameId && !isCurrentMission;
  });

  if (duplicate) {
    showAlert("createMsg", "That mission ID already exists.", "error");
    return false;
  }

  return true;
}

function validateBounty() {
  const title = $("fTitle").value.trim();
  const description = $("fDesc").value.trim();
  const reward = Number($("fReward").value);

  if (!title) {
    showAlert("createMsg", "Title is required.", "error");
    return false;
  }

  if (!description) {
    showAlert("createMsg", "Description is required.", "error");
    return false;
  }

  if (!Number.isFinite(reward) || reward < 1) {
    showAlert("createMsg", "Reward must be at least 1 coin.", "error");
    return false;
  }

  return true;
}

function fillMission(mission) {
  $("fMissionId").value = mission.id || "";
  $("fTitle").value = mission.title || "";
  $("fSubtitle").value = mission.subtitle || "";
  $("fCategory").value = mission.category || "Cryptography";
  $("fDifficulty").value = mission.difficulty || "Easy";
  $("fXp").value = mission.xp || 0;
  $("fCoins").value = mission.coins || 0;
  $("fDesc").value = mission.description || "";
  $("fPayload").value = mission.payload || "";
  $("fHint").value = mission.hint || "";
}

function handleSubmit(event) {
  event.preventDefault();

  const valid = isBounty ? validateBounty() : validateMission();
  if (valid) {
    showAlert("createMsg", "Preview only. Changes are not saved.");
  }
}

function init() {
  applyType();

  if (isEdit) {
    const mission = CIPHER_DATA.missions.find(item => item.id === editId);
    if (!mission) {
      showAlert("createMsg", "Mission not found.", "error");
      $("btnSubmit").disabled = true;
      return;
    }
    fillMission(mission);
  }

  $("btnSubmit").textContent += " (preview)";
  $("createForm").addEventListener("submit", handleSubmit);
}

init();
