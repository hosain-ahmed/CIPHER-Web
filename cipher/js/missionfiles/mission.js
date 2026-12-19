const TYPE = document.body.dataset.type === "bounty" ? "bounty" : "mission";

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
  $("mPayload").hidden = !mission.payload;
  setText("mHint", mission.hint || "");
  $("btnHint").hidden = !mission.hint;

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

    showAlert("result", "Preview only. Answers are not checked.");
  });

  $("btnEdit").href = "create.html?type=mission&id=" + encodeURIComponent(mission.id);
}

const id = new URLSearchParams(window.location.search).get("id");
const items = TYPE === "bounty" ? CIPHER_DATA.bounties : CIPHER_DATA.missions;
const item = id === null ? items[0] : items.find(entry => String(entry.id) === id);

if (!item) {
  const message = TYPE === "bounty" ? "Bounty not found." : "Mission not found.";
  showAlert("missionError", message, "error");
} else if (TYPE === "bounty") {
  renderBounty(item);
} else {
  renderMission(item);
  wireMission(item);
}
