const TYPE = document.body.dataset.type === "bounty" ? "bounty" : "mission";

const $ = (id) => document.getElementById(id);

function setText(id, value) {
  const element = $(id);
  if (element) {
    element.textContent = value;
  }
}

function showError(message) {
  const box = $("missionError");
  if (!box) {
    return;
  }
  box.textContent = message;
  box.hidden = false;
}

function showNotice(id, message) {
  const box = $(id);
  if (!box) {
    return;
  }
  box.className = "alert alert-info";
  box.textContent = message;
  box.hidden = false;
}

function renderMission(mission) {
  document.title = mission.id + " | CIPHER";

  setText("mTitle", mission.id + ": " + mission.title);
  setText("mMeta",
    (mission.category || "-") + " · " +
    (mission.difficulty || "-") + " · " +
    (mission.xp || 0) + " XP · " +
    (mission.coins || 0) + " Coins");
  setText("mDesc", mission.description || "No further details were provided for this mission.");
  setText("mPayload", mission.payload || "");
  setText("mHint", mission.hint || "No hint for this mission.");

  if ($("missionBody")) {
    $("missionBody").hidden = false;
  }
}

function renderBounty(bounty) {
  document.title = (bounty.title || bounty.id) + " | CIPHER";

  setText("mTitle", bounty.title || "Bounty");
  setText("mMeta",
    "Posted by " + (bounty.postedBy || "-") + " · " +
    (bounty.reward || 0) + " Coins · " +
    (bounty.status === "claimed" ? "Claimed" : "Open"));
  setText("mDesc", bounty.description || "No further details were provided for this bounty.");

  if ($("missionBody")) {
    $("missionBody").hidden = false;
  }
}

function wireMission(mission) {
  $("btnHint").addEventListener("click", function () {
    const box = $("mHint");
    box.hidden = !box.hidden;
    $("btnHint").textContent = box.hidden ? "Show hint" : "Hide hint";
  });

  $("answerForm").addEventListener("submit", function (event) {
    event.preventDefault();

    showNotice("result", "Preview only. Answers are not checked.");
  });

  $("btnEdit").href = "create.html?type=mission&id=" + encodeURIComponent(mission.id);
}

function initMission(id) {
  const mission = CIPHER_DATA.missions.find(item => item.id === id);

  if (!mission) {
    showError("Mission not found.");
    return;
  }

  renderMission(mission);
  wireMission(mission);
}

function initBounty(id) {
  const bounty = CIPHER_DATA.bounties.find(item => String(item.id) === id);

  if (!bounty) {
    showError("Bounty not found.");
    return;
  }

  renderBounty(bounty);
}

function init() {
  const id = new URLSearchParams(window.location.search).get("id") ?? (TYPE === "bounty" ? "1" : "C-101");

  if (!id) {
    showError("No " + TYPE + " selected. Go back and pick one.");
    return;
  }

  if (TYPE === "bounty") {
    initBounty(id);
  } else {
    initMission(id);
  }
}

init();
